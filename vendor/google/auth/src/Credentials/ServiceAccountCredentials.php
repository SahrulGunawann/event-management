<?php


namespace Google\Auth\Credentials;

use Firebase\JWT\JWT;
use Google\Auth\CredentialsLoader;
use Google\Auth\GetQuotaProjectInterface;
use Google\Auth\Iam;
use Google\Auth\OAuth2;
use Google\Auth\ProjectIdProviderInterface;
use Google\Auth\ServiceAccountSignerTrait;
use Google\Auth\SignBlobInterface;
use InvalidArgumentException;


class ServiceAccountCredentials extends CredentialsLoader implements
    GetQuotaProjectInterface,
    SignBlobInterface,
    ProjectIdProviderInterface
{
    use ServiceAccountSignerTrait;

    
    private const CRED_TYPE = 'sa';
    private const IAM_SCOPE = 'https://www.googleapis.com/auth/iam';

    
    protected $auth;

    
    protected $quotaProject;

    
    protected $projectId;

    
    private $lastReceivedJwtAccessToken;

    
    private $useJwtAccessWithScope = false;

    
    private $jwtAccessCredentials;

    
    private string $universeDomain;

    
    private bool $isIdTokenRequest = false;

    
    public function __construct(
        $scope,
        $jsonKey,
        $sub = null,
        $targetAudience = null
    ) {
        if (is_string($jsonKey)) {
            if (!file_exists($jsonKey)) {
                throw new \InvalidArgumentException('file does not exist');
            }
            $jsonKeyStream = file_get_contents($jsonKey);
            if (!$jsonKey = json_decode((string) $jsonKeyStream, true)) {
                throw new \LogicException('invalid json for auth config');
            }
        }
        if (!array_key_exists('client_email', $jsonKey)) {
            throw new \InvalidArgumentException(
                'json key is missing the client_email field'
            );
        }
        if (!array_key_exists('private_key', $jsonKey)) {
            throw new \InvalidArgumentException(
                'json key is missing the private_key field'
            );
        }
        if (array_key_exists('quota_project_id', $jsonKey)) {
            $this->quotaProject = (string) $jsonKey['quota_project_id'];
        }
        if ($scope && $targetAudience) {
            throw new InvalidArgumentException(
                'Scope and targetAudience cannot both be supplied'
            );
        }
        $additionalClaims = [];
        if ($targetAudience) {
            $additionalClaims = ['target_audience' => $targetAudience];
            $this->isIdTokenRequest = true;
        }
        $this->auth = new OAuth2([
            'audience' => self::TOKEN_CREDENTIAL_URI,
            'issuer' => $jsonKey['client_email'],
            'scope' => $scope,
            'signingAlgorithm' => 'RS256',
            'signingKey' => $jsonKey['private_key'],
            'signingKeyId' => $jsonKey['private_key_id'] ?? null,
            'sub' => $sub,
            'tokenCredentialUri' => self::TOKEN_CREDENTIAL_URI,
            'additionalClaims' => $additionalClaims,
        ]);

        $this->projectId = $jsonKey['project_id'] ?? null;
        $this->universeDomain = $jsonKey['universe_domain'] ?? self::DEFAULT_UNIVERSE_DOMAIN;
    }

    
    public function useJwtAccessWithScope()
    {
        $this->useJwtAccessWithScope = true;
    }

    
    public function fetchAuthToken(?callable $httpHandler = null, array $headers = [])
    {
        if ($this->useSelfSignedJwt()) {
            $jwtCreds = $this->createJwtAccessCredentials();

            $accessToken = $jwtCreds->fetchAuthToken($httpHandler);

            if ($lastReceivedToken = $jwtCreds->getLastReceivedToken()) {
                
                $this->lastReceivedJwtAccessToken = $lastReceivedToken;
            }

            return $accessToken;
        }

        if ($this->isIdTokenRequest && $this->getUniverseDomain() !== self::DEFAULT_UNIVERSE_DOMAIN) {
            $now = time();
            $jwt = Jwt::encode(
                [
                    'iss' => $this->auth->getIssuer(),
                    'sub' => $this->auth->getIssuer(),
                    'scope' => self::IAM_SCOPE,
                    'exp' => ($now + $this->auth->getExpiry()),
                    'iat' => ($now - OAuth2::DEFAULT_SKEW_SECONDS),
                ],
                $this->auth->getSigningKey(),
                $this->auth->getSigningAlgorithm(),
                $this->auth->getSigningKeyId()
            );
            
            $idToken = (new Iam($httpHandler, $this->getUniverseDomain()))->generateIdToken(
                $this->auth->getIssuer(),
                $this->auth->getAdditionalClaims()['target_audience'],
                $jwt,
                $this->applyTokenEndpointMetrics($headers, 'it')
            );
            return ['id_token' => $idToken];
        }
        return $this->auth->fetchAuthToken(
            $httpHandler,
            $this->applyTokenEndpointMetrics($headers, $this->isIdTokenRequest ? 'it' : 'at')
        );
    }

    
    public function getCacheKey()
    {
        $scopeOrAudience = $this->auth->getScope();
        if (!$scopeOrAudience) {
            $scopeOrAudience = $this->auth->getAudience();
        }

        $key = $this->auth->getIssuer() . '.' . $scopeOrAudience;
        if ($sub = $this->auth->getSub()) {
            $key .= '.' . $sub;
        }

        return $key;
    }

    
    public function getLastReceivedToken()
    {
        
        
        return $this->useSelfSignedJwt()
            ? $this->lastReceivedJwtAccessToken
            : $this->auth->getLastReceivedToken();
    }

    
    public function getProjectId(?callable $httpHandler = null)
    {
        return $this->projectId;
    }

    
    public function updateMetadata(
        $metadata,
        $authUri = null,
        ?callable $httpHandler = null
    ) {
        
        if (!$this->useSelfSignedJwt()) {
            return parent::updateMetadata($metadata, $authUri, $httpHandler);
        }

        $jwtCreds = $this->createJwtAccessCredentials();
        if ($this->auth->getScope()) {
            
            $updatedMetadata = $jwtCreds->updateMetadata($metadata, null, $httpHandler);
        } else {
            $updatedMetadata = $jwtCreds->updateMetadata($metadata, $authUri, $httpHandler);
        }

        if ($lastReceivedToken = $jwtCreds->getLastReceivedToken()) {
            
            $this->lastReceivedJwtAccessToken = $lastReceivedToken;
        }

        return $updatedMetadata;
    }

    
    private function createJwtAccessCredentials()
    {
        if (!$this->jwtAccessCredentials) {
            
            $credJson = [
                'private_key' => $this->auth->getSigningKey(),
                'client_email' => $this->auth->getIssuer(),
            ];
            $this->jwtAccessCredentials = new ServiceAccountJwtAccessCredentials(
                $credJson,
                $this->auth->getScope()
            );
        }

        return $this->jwtAccessCredentials;
    }

    
    public function setSub($sub)
    {
        $this->auth->setSub($sub);
    }

    
    public function getClientName(?callable $httpHandler = null)
    {
        return $this->auth->getIssuer();
    }

    
    public function getPrivateKey()
    {
        return $this->auth->getSigningKey();
    }

    
    public function getQuotaProject()
    {
        return $this->quotaProject;
    }

    
    public function getUniverseDomain(): string
    {
        return $this->universeDomain;
    }

    protected function getCredType(): string
    {
        return self::CRED_TYPE;
    }

    
    private function useSelfSignedJwt()
    {
        
        
        if (null !== $this->auth->getSub()) {
            
            if ($this->getUniverseDomain() !== self::DEFAULT_UNIVERSE_DOMAIN) {
                throw new \LogicException(sprintf(
                    'Service Account subject is configured for the credential. Domain-wide ' .
                    'delegation is not supported in universes other than %s.',
                    self::DEFAULT_UNIVERSE_DOMAIN
                ));
            }
            return false;
        }

        
        if ($this->isIdTokenRequest) {
            return false;
        }

        
        if ($this->useJwtAccessWithScope) {
            return true;
        }

        
        if ($this->getUniverseDomain() !== self::DEFAULT_UNIVERSE_DOMAIN) {
            return true;
        }

        return is_null($this->auth->getScope());
    }
}
