<?php


namespace Google\Service\Dfareporting;

class ReportDelivery extends \Google\Collection
{
  public const EMAIL_OWNER_DELIVERY_TYPE_LINK = 'LINK';
  public const EMAIL_OWNER_DELIVERY_TYPE_ATTACHMENT = 'ATTACHMENT';
  protected $collection_key = 'recipients';
  
  public $emailOwner;
  
  public $emailOwnerDeliveryType;
  
  public $message;
  protected $recipientsType = Recipient::class;
  protected $recipientsDataType = 'array';

  
  public function setEmailOwner($emailOwner)
  {
    $this->emailOwner = $emailOwner;
  }
  
  public function getEmailOwner()
  {
    return $this->emailOwner;
  }
  
  public function setEmailOwnerDeliveryType($emailOwnerDeliveryType)
  {
    $this->emailOwnerDeliveryType = $emailOwnerDeliveryType;
  }
  
  public function getEmailOwnerDeliveryType()
  {
    return $this->emailOwnerDeliveryType;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setRecipients($recipients)
  {
    $this->recipients = $recipients;
  }
  
  public function getRecipients()
  {
    return $this->recipients;
  }
}


class_alias(ReportDelivery::class, 'Google_Service_Dfareporting_ReportDelivery');
