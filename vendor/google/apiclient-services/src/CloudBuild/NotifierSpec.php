<?php


namespace Google\Service\CloudBuild;

class NotifierSpec extends \Google\Collection
{
  protected $collection_key = 'secrets';
  protected $notificationType = Notification::class;
  protected $notificationDataType = '';
  public $notification;
  protected $secretsType = NotifierSecret::class;
  protected $secretsDataType = 'array';
  public $secrets;

  
  public function setNotification(Notification $notification)
  {
    $this->notification = $notification;
  }
  
  public function getNotification()
  {
    return $this->notification;
  }
  
  public function setSecrets($secrets)
  {
    $this->secrets = $secrets;
  }
  
  public function getSecrets()
  {
    return $this->secrets;
  }
}


class_alias(NotifierSpec::class, 'Google_Service_CloudBuild_NotifierSpec');
