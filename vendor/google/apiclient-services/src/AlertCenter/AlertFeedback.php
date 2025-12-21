<?php


namespace Google\Service\AlertCenter;

class AlertFeedback extends \Google\Model
{
  
  public const TYPE_ALERT_FEEDBACK_TYPE_UNSPECIFIED = 'ALERT_FEEDBACK_TYPE_UNSPECIFIED';
  
  public const TYPE_NOT_USEFUL = 'NOT_USEFUL';
  
  public const TYPE_SOMEWHAT_USEFUL = 'SOMEWHAT_USEFUL';
  
  public const TYPE_VERY_USEFUL = 'VERY_USEFUL';
  
  public $alertId;
  
  public $createTime;
  
  public $customerId;
  
  public $email;
  
  public $feedbackId;
  
  public $type;

  
  public function setAlertId($alertId)
  {
    $this->alertId = $alertId;
  }
  
  public function getAlertId()
  {
    return $this->alertId;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCustomerId($customerId)
  {
    $this->customerId = $customerId;
  }
  
  public function getCustomerId()
  {
    return $this->customerId;
  }
  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setFeedbackId($feedbackId)
  {
    $this->feedbackId = $feedbackId;
  }
  
  public function getFeedbackId()
  {
    return $this->feedbackId;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(AlertFeedback::class, 'Google_Service_AlertCenter_AlertFeedback');
