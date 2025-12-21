<?php


namespace Google\Service\Eventarc;

class GoogleApiSource extends \Google\Model
{
  
  public $annotations;
  
  public $createTime;
  
  public $cryptoKeyName;
  
  public $destination;
  
  public $displayName;
  
  public $etag;
  
  public $labels;
  protected $loggingConfigType = LoggingConfig::class;
  protected $loggingConfigDataType = '';
  
  public $name;
  protected $organizationSubscriptionType = OrganizationSubscription::class;
  protected $organizationSubscriptionDataType = '';
  protected $projectSubscriptionsType = ProjectSubscriptions::class;
  protected $projectSubscriptionsDataType = '';
  
  public $uid;
  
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
  
  public function setCryptoKeyName($cryptoKeyName)
  {
    $this->cryptoKeyName = $cryptoKeyName;
  }
  
  public function getCryptoKeyName()
  {
    return $this->cryptoKeyName;
  }
  
  public function setDestination($destination)
  {
    $this->destination = $destination;
  }
  
  public function getDestination()
  {
    return $this->destination;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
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
  
  public function setLoggingConfig(LoggingConfig $loggingConfig)
  {
    $this->loggingConfig = $loggingConfig;
  }
  
  public function getLoggingConfig()
  {
    return $this->loggingConfig;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOrganizationSubscription(OrganizationSubscription $organizationSubscription)
  {
    $this->organizationSubscription = $organizationSubscription;
  }
  
  public function getOrganizationSubscription()
  {
    return $this->organizationSubscription;
  }
  
  public function setProjectSubscriptions(ProjectSubscriptions $projectSubscriptions)
  {
    $this->projectSubscriptions = $projectSubscriptions;
  }
  
  public function getProjectSubscriptions()
  {
    return $this->projectSubscriptions;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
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


class_alias(GoogleApiSource::class, 'Google_Service_Eventarc_GoogleApiSource');
