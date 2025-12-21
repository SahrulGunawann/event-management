<?php


namespace Google\Service\FirebaseCloudMessaging;

class AndroidConfig extends \Google\Model
{
  
  public const PRIORITY_NORMAL = 'NORMAL';
  
  public const PRIORITY_HIGH = 'HIGH';
  
  public $bandwidthConstrainedOk;
  
  public $collapseKey;
  
  public $data;
  
  public $directBootOk;
  protected $fcmOptionsType = AndroidFcmOptions::class;
  protected $fcmOptionsDataType = '';
  protected $notificationType = AndroidNotification::class;
  protected $notificationDataType = '';
  
  public $priority;
  
  public $restrictedPackageName;
  
  public $restrictedSatelliteOk;
  
  public $ttl;

  
  public function setBandwidthConstrainedOk($bandwidthConstrainedOk)
  {
    $this->bandwidthConstrainedOk = $bandwidthConstrainedOk;
  }
  
  public function getBandwidthConstrainedOk()
  {
    return $this->bandwidthConstrainedOk;
  }
  
  public function setCollapseKey($collapseKey)
  {
    $this->collapseKey = $collapseKey;
  }
  
  public function getCollapseKey()
  {
    return $this->collapseKey;
  }
  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setDirectBootOk($directBootOk)
  {
    $this->directBootOk = $directBootOk;
  }
  
  public function getDirectBootOk()
  {
    return $this->directBootOk;
  }
  
  public function setFcmOptions(AndroidFcmOptions $fcmOptions)
  {
    $this->fcmOptions = $fcmOptions;
  }
  
  public function getFcmOptions()
  {
    return $this->fcmOptions;
  }
  
  public function setNotification(AndroidNotification $notification)
  {
    $this->notification = $notification;
  }
  
  public function getNotification()
  {
    return $this->notification;
  }
  
  public function setPriority($priority)
  {
    $this->priority = $priority;
  }
  
  public function getPriority()
  {
    return $this->priority;
  }
  
  public function setRestrictedPackageName($restrictedPackageName)
  {
    $this->restrictedPackageName = $restrictedPackageName;
  }
  
  public function getRestrictedPackageName()
  {
    return $this->restrictedPackageName;
  }
  
  public function setRestrictedSatelliteOk($restrictedSatelliteOk)
  {
    $this->restrictedSatelliteOk = $restrictedSatelliteOk;
  }
  
  public function getRestrictedSatelliteOk()
  {
    return $this->restrictedSatelliteOk;
  }
  
  public function setTtl($ttl)
  {
    $this->ttl = $ttl;
  }
  
  public function getTtl()
  {
    return $this->ttl;
  }
}


class_alias(AndroidConfig::class, 'Google_Service_FirebaseCloudMessaging_AndroidConfig');
