<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteBabelMessageProps extends \Google\Model
{
  
  public $clientGeneratedId;
  protected $contentExtensionType = ChatContentExtension::class;
  protected $contentExtensionDataType = '';
  protected $deliveryMediumType = DeliveryMedium::class;
  protected $deliveryMediumDataType = '';
  
  public $eventId;
  protected $messageContentType = MessageContent::class;
  protected $messageContentDataType = '';
  
  public $wasUpdatedByBackfill;

  
  public function setClientGeneratedId($clientGeneratedId)
  {
    $this->clientGeneratedId = $clientGeneratedId;
  }
  
  public function getClientGeneratedId()
  {
    return $this->clientGeneratedId;
  }
  
  public function setContentExtension(ChatContentExtension $contentExtension)
  {
    $this->contentExtension = $contentExtension;
  }
  
  public function getContentExtension()
  {
    return $this->contentExtension;
  }
  
  public function setDeliveryMedium(DeliveryMedium $deliveryMedium)
  {
    $this->deliveryMedium = $deliveryMedium;
  }
  
  public function getDeliveryMedium()
  {
    return $this->deliveryMedium;
  }
  
  public function setEventId($eventId)
  {
    $this->eventId = $eventId;
  }
  
  public function getEventId()
  {
    return $this->eventId;
  }
  
  public function setMessageContent(MessageContent $messageContent)
  {
    $this->messageContent = $messageContent;
  }
  
  public function getMessageContent()
  {
    return $this->messageContent;
  }
  
  public function setWasUpdatedByBackfill($wasUpdatedByBackfill)
  {
    $this->wasUpdatedByBackfill = $wasUpdatedByBackfill;
  }
  
  public function getWasUpdatedByBackfill()
  {
    return $this->wasUpdatedByBackfill;
  }
}


class_alias(AppsDynamiteBabelMessageProps::class, 'Google_Service_CloudSearch_AppsDynamiteBabelMessageProps');
