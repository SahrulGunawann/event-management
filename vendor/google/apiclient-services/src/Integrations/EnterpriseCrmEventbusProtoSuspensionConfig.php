<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoSuspensionConfig extends \Google\Collection
{
  protected $collection_key = 'whoMayResolve';
  
  public $customMessage;
  protected $notificationsType = EnterpriseCrmEventbusProtoNotification::class;
  protected $notificationsDataType = 'array';
  protected $suspensionExpirationType = EnterpriseCrmEventbusProtoSuspensionExpiration::class;
  protected $suspensionExpirationDataType = '';
  protected $whoMayResolveType = EnterpriseCrmEventbusProtoSuspensionAuthPermissions::class;
  protected $whoMayResolveDataType = 'array';

  
  public function setCustomMessage($customMessage)
  {
    $this->customMessage = $customMessage;
  }
  
  public function getCustomMessage()
  {
    return $this->customMessage;
  }
  
  public function setNotifications($notifications)
  {
    $this->notifications = $notifications;
  }
  
  public function getNotifications()
  {
    return $this->notifications;
  }
  
  public function setSuspensionExpiration(EnterpriseCrmEventbusProtoSuspensionExpiration $suspensionExpiration)
  {
    $this->suspensionExpiration = $suspensionExpiration;
  }
  
  public function getSuspensionExpiration()
  {
    return $this->suspensionExpiration;
  }
  
  public function setWhoMayResolve($whoMayResolve)
  {
    $this->whoMayResolve = $whoMayResolve;
  }
  
  public function getWhoMayResolve()
  {
    return $this->whoMayResolve;
  }
}


class_alias(EnterpriseCrmEventbusProtoSuspensionConfig::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoSuspensionConfig');
