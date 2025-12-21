<?php


namespace Google\Service\Appengine;

class Application extends \Google\Collection
{
  
  public const DATABASE_TYPE_DATABASE_TYPE_UNSPECIFIED = 'DATABASE_TYPE_UNSPECIFIED';
  
  public const DATABASE_TYPE_CLOUD_DATASTORE = 'CLOUD_DATASTORE';
  
  public const DATABASE_TYPE_CLOUD_FIRESTORE = 'CLOUD_FIRESTORE';
  
  public const DATABASE_TYPE_CLOUD_DATASTORE_COMPATIBILITY = 'CLOUD_DATASTORE_COMPATIBILITY';
  
  public const SERVING_STATUS_UNSPECIFIED = 'UNSPECIFIED';
  
  public const SERVING_STATUS_SERVING = 'SERVING';
  
  public const SERVING_STATUS_USER_DISABLED = 'USER_DISABLED';
  
  public const SERVING_STATUS_SYSTEM_DISABLED = 'SYSTEM_DISABLED';
  
  public const SSL_POLICY_SSL_POLICY_UNSPECIFIED = 'SSL_POLICY_UNSPECIFIED';
  
  public const SSL_POLICY_DEFAULT = 'DEFAULT';
  
  public const SSL_POLICY_MODERN = 'MODERN';
  protected $collection_key = 'dispatchRules';
  
  public $authDomain;
  
  public $codeBucket;
  
  public $databaseType;
  
  public $defaultBucket;
  
  public $defaultCookieExpiration;
  
  public $defaultHostname;
  protected $dispatchRulesType = UrlDispatchRule::class;
  protected $dispatchRulesDataType = 'array';
  protected $featureSettingsType = FeatureSettings::class;
  protected $featureSettingsDataType = '';
  
  public $gcrDomain;
  
  public $generatedCustomerMetadata;
  protected $iapType = IdentityAwareProxy::class;
  protected $iapDataType = '';
  
  public $id;
  
  public $locationId;
  
  public $name;
  
  public $serviceAccount;
  
  public $servingStatus;
  
  public $sslPolicy;

  
  public function setAuthDomain($authDomain)
  {
    $this->authDomain = $authDomain;
  }
  
  public function getAuthDomain()
  {
    return $this->authDomain;
  }
  
  public function setCodeBucket($codeBucket)
  {
    $this->codeBucket = $codeBucket;
  }
  
  public function getCodeBucket()
  {
    return $this->codeBucket;
  }
  
  public function setDatabaseType($databaseType)
  {
    $this->databaseType = $databaseType;
  }
  
  public function getDatabaseType()
  {
    return $this->databaseType;
  }
  
  public function setDefaultBucket($defaultBucket)
  {
    $this->defaultBucket = $defaultBucket;
  }
  
  public function getDefaultBucket()
  {
    return $this->defaultBucket;
  }
  
  public function setDefaultCookieExpiration($defaultCookieExpiration)
  {
    $this->defaultCookieExpiration = $defaultCookieExpiration;
  }
  
  public function getDefaultCookieExpiration()
  {
    return $this->defaultCookieExpiration;
  }
  
  public function setDefaultHostname($defaultHostname)
  {
    $this->defaultHostname = $defaultHostname;
  }
  
  public function getDefaultHostname()
  {
    return $this->defaultHostname;
  }
  
  public function setDispatchRules($dispatchRules)
  {
    $this->dispatchRules = $dispatchRules;
  }
  
  public function getDispatchRules()
  {
    return $this->dispatchRules;
  }
  
  public function setFeatureSettings(FeatureSettings $featureSettings)
  {
    $this->featureSettings = $featureSettings;
  }
  
  public function getFeatureSettings()
  {
    return $this->featureSettings;
  }
  
  public function setGcrDomain($gcrDomain)
  {
    $this->gcrDomain = $gcrDomain;
  }
  
  public function getGcrDomain()
  {
    return $this->gcrDomain;
  }
  
  public function setGeneratedCustomerMetadata($generatedCustomerMetadata)
  {
    $this->generatedCustomerMetadata = $generatedCustomerMetadata;
  }
  
  public function getGeneratedCustomerMetadata()
  {
    return $this->generatedCustomerMetadata;
  }
  
  public function setIap(IdentityAwareProxy $iap)
  {
    $this->iap = $iap;
  }
  
  public function getIap()
  {
    return $this->iap;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setLocationId($locationId)
  {
    $this->locationId = $locationId;
  }
  
  public function getLocationId()
  {
    return $this->locationId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setServingStatus($servingStatus)
  {
    $this->servingStatus = $servingStatus;
  }
  
  public function getServingStatus()
  {
    return $this->servingStatus;
  }
  
  public function setSslPolicy($sslPolicy)
  {
    $this->sslPolicy = $sslPolicy;
  }
  
  public function getSslPolicy()
  {
    return $this->sslPolicy;
  }
}


class_alias(Application::class, 'Google_Service_Appengine_Application');
