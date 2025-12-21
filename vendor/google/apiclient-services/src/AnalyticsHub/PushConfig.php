<?php


namespace Google\Service\AnalyticsHub;

class PushConfig extends \Google\Model
{
  
  public $attributes;
  protected $noWrapperType = NoWrapper::class;
  protected $noWrapperDataType = '';
  protected $oidcTokenType = OidcToken::class;
  protected $oidcTokenDataType = '';
  protected $pubsubWrapperType = PubsubWrapper::class;
  protected $pubsubWrapperDataType = '';
  
  public $pushEndpoint;

  
  public function setAttributes($attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setNoWrapper(NoWrapper $noWrapper)
  {
    $this->noWrapper = $noWrapper;
  }
  
  public function getNoWrapper()
  {
    return $this->noWrapper;
  }
  
  public function setOidcToken(OidcToken $oidcToken)
  {
    $this->oidcToken = $oidcToken;
  }
  
  public function getOidcToken()
  {
    return $this->oidcToken;
  }
  
  public function setPubsubWrapper(PubsubWrapper $pubsubWrapper)
  {
    $this->pubsubWrapper = $pubsubWrapper;
  }
  
  public function getPubsubWrapper()
  {
    return $this->pubsubWrapper;
  }
  
  public function setPushEndpoint($pushEndpoint)
  {
    $this->pushEndpoint = $pushEndpoint;
  }
  
  public function getPushEndpoint()
  {
    return $this->pushEndpoint;
  }
}


class_alias(PushConfig::class, 'Google_Service_AnalyticsHub_PushConfig');
