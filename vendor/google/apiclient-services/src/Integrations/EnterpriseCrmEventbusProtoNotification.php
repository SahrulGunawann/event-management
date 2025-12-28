<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoNotification extends \Google\Model
{
  protected $buganizerNotificationType = EnterpriseCrmEventbusProtoBuganizerNotification::class;
  protected $buganizerNotificationDataType = '';
  protected $emailAddressType = EnterpriseCrmEventbusProtoAddress::class;
  protected $emailAddressDataType = '';
  
  public $escalatorQueue;
  
  public $pubsubTopic;
  protected $requestType = EnterpriseCrmEventbusProtoCustomSuspensionRequest::class;
  protected $requestDataType = '';

  
  public function setBuganizerNotification(EnterpriseCrmEventbusProtoBuganizerNotification $buganizerNotification)
  {
    $this->buganizerNotification = $buganizerNotification;
  }
  
  public function getBuganizerNotification()
  {
    return $this->buganizerNotification;
  }
  
  public function setEmailAddress(EnterpriseCrmEventbusProtoAddress $emailAddress)
  {
    $this->emailAddress = $emailAddress;
  }
  
  public function getEmailAddress()
  {
    return $this->emailAddress;
  }
  
  public function setEscalatorQueue($escalatorQueue)
  {
    $this->escalatorQueue = $escalatorQueue;
  }
  
  public function getEscalatorQueue()
  {
    return $this->escalatorQueue;
  }
  
  public function setPubsubTopic($pubsubTopic)
  {
    $this->pubsubTopic = $pubsubTopic;
  }
  
  public function getPubsubTopic()
  {
    return $this->pubsubTopic;
  }
  
  public function setRequest(EnterpriseCrmEventbusProtoCustomSuspensionRequest $request)
  {
    $this->request = $request;
  }
  
  public function getRequest()
  {
    return $this->request;
  }
}


class_alias(EnterpriseCrmEventbusProtoNotification::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoNotification');
