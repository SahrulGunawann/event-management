<?php


namespace Google\Service\DeveloperConnect;

class AccountConnector extends \Google\Model
{
  
  public $annotations;
  
  public $createTime;
  
  public $etag;
  
  public $labels;
  
  public $name;
  
  public $oauthStartUri;
  protected $providerOauthConfigType = ProviderOAuthConfig::class;
  protected $providerOauthConfigDataType = '';
  
  public $updateTime;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOauthStartUri($oauthStartUri)
  {
    $this->oauthStartUri = $oauthStartUri;
  }
  
  public function getOauthStartUri()
  {
    return $this->oauthStartUri;
  }
  
  public function setProviderOauthConfig(ProviderOAuthConfig $providerOauthConfig)
  {
    $this->providerOauthConfig = $providerOauthConfig;
  }
  
  public function getProviderOauthConfig()
  {
    return $this->providerOauthConfig;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(AccountConnector::class, 'Google_Service_DeveloperConnect_AccountConnector');
