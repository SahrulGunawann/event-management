<?php


namespace Google\Service\Walletobjects;

class Message extends \Google\Model
{
  public const MESSAGE_TYPE_MESSAGE_TYPE_UNSPECIFIED = 'MESSAGE_TYPE_UNSPECIFIED';
  
  public const MESSAGE_TYPE_TEXT = 'TEXT';
  
  public const MESSAGE_TYPE_text = 'text';
  
  public const MESSAGE_TYPE_EXPIRATION_NOTIFICATION = 'EXPIRATION_NOTIFICATION';
  
  public const MESSAGE_TYPE_expirationNotification = 'expirationNotification';
  
  public const MESSAGE_TYPE_TEXT_AND_NOTIFY = 'TEXT_AND_NOTIFY';
  
  public $body;
  protected $displayIntervalType = TimeInterval::class;
  protected $displayIntervalDataType = '';
  
  public $header;
  
  public $id;
  
  public $kind;
  protected $localizedBodyType = LocalizedString::class;
  protected $localizedBodyDataType = '';
  protected $localizedHeaderType = LocalizedString::class;
  protected $localizedHeaderDataType = '';
  
  public $messageType;

  
  public function setBody($body)
  {
    $this->body = $body;
  }
  
  public function getBody()
  {
    return $this->body;
  }
  
  public function setDisplayInterval(TimeInterval $displayInterval)
  {
    $this->displayInterval = $displayInterval;
  }
  
  public function getDisplayInterval()
  {
    return $this->displayInterval;
  }
  
  public function setHeader($header)
  {
    $this->header = $header;
  }
  
  public function getHeader()
  {
    return $this->header;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLocalizedBody(LocalizedString $localizedBody)
  {
    $this->localizedBody = $localizedBody;
  }
  
  public function getLocalizedBody()
  {
    return $this->localizedBody;
  }
  
  public function setLocalizedHeader(LocalizedString $localizedHeader)
  {
    $this->localizedHeader = $localizedHeader;
  }
  
  public function getLocalizedHeader()
  {
    return $this->localizedHeader;
  }
  
  public function setMessageType($messageType)
  {
    $this->messageType = $messageType;
  }
  
  public function getMessageType()
  {
    return $this->messageType;
  }
}


class_alias(Message::class, 'Google_Service_Walletobjects_Message');
