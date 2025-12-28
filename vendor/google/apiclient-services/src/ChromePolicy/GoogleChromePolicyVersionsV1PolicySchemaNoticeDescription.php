<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyVersionsV1PolicySchemaNoticeDescription extends \Google\Model
{
  
  public $acknowledgementRequired;
  
  public $field;
  
  public $noticeMessage;
  
  public $noticeValue;

  
  public function setAcknowledgementRequired($acknowledgementRequired)
  {
    $this->acknowledgementRequired = $acknowledgementRequired;
  }
  
  public function getAcknowledgementRequired()
  {
    return $this->acknowledgementRequired;
  }
  
  public function setField($field)
  {
    $this->field = $field;
  }
  
  public function getField()
  {
    return $this->field;
  }
  
  public function setNoticeMessage($noticeMessage)
  {
    $this->noticeMessage = $noticeMessage;
  }
  
  public function getNoticeMessage()
  {
    return $this->noticeMessage;
  }
  
  public function setNoticeValue($noticeValue)
  {
    $this->noticeValue = $noticeValue;
  }
  
  public function getNoticeValue()
  {
    return $this->noticeValue;
  }
}


class_alias(GoogleChromePolicyVersionsV1PolicySchemaNoticeDescription::class, 'Google_Service_ChromePolicy_GoogleChromePolicyVersionsV1PolicySchemaNoticeDescription');
