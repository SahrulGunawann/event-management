<?php


namespace Google\Service\Eventarc;

class GoogleCloudEventarcV1PipelineDestinationAuthenticationConfig extends \Google\Model
{
  protected $googleOidcType = GoogleCloudEventarcV1PipelineDestinationAuthenticationConfigOidcToken::class;
  protected $googleOidcDataType = '';
  protected $oauthTokenType = GoogleCloudEventarcV1PipelineDestinationAuthenticationConfigOAuthToken::class;
  protected $oauthTokenDataType = '';

  
  public function setGoogleOidc(GoogleCloudEventarcV1PipelineDestinationAuthenticationConfigOidcToken $googleOidc)
  {
    $this->googleOidc = $googleOidc;
  }
  
  public function getGoogleOidc()
  {
    return $this->googleOidc;
  }
  
  public function setOauthToken(GoogleCloudEventarcV1PipelineDestinationAuthenticationConfigOAuthToken $oauthToken)
  {
    $this->oauthToken = $oauthToken;
  }
  
  public function getOauthToken()
  {
    return $this->oauthToken;
  }
}


class_alias(GoogleCloudEventarcV1PipelineDestinationAuthenticationConfig::class, 'Google_Service_Eventarc_GoogleCloudEventarcV1PipelineDestinationAuthenticationConfig');
