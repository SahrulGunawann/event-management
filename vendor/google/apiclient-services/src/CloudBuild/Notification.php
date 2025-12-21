<?php


namespace Google\Service\CloudBuild;

class Notification extends \Google\Model
{
  
  public $filter;
  protected $httpDeliveryType = HTTPDelivery::class;
  protected $httpDeliveryDataType = '';
  public $httpDelivery;
  protected $slackDeliveryType = SlackDelivery::class;
  protected $slackDeliveryDataType = '';
  public $slackDelivery;
  protected $smtpDeliveryType = SMTPDelivery::class;
  protected $smtpDeliveryDataType = '';
  public $smtpDelivery;
  
  public $structDelivery;

  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setHttpDelivery(HTTPDelivery $httpDelivery)
  {
    $this->httpDelivery = $httpDelivery;
  }
  
  public function getHttpDelivery()
  {
    return $this->httpDelivery;
  }
  
  public function setSlackDelivery(SlackDelivery $slackDelivery)
  {
    $this->slackDelivery = $slackDelivery;
  }
  
  public function getSlackDelivery()
  {
    return $this->slackDelivery;
  }
  
  public function setSmtpDelivery(SMTPDelivery $smtpDelivery)
  {
    $this->smtpDelivery = $smtpDelivery;
  }
  
  public function getSmtpDelivery()
  {
    return $this->smtpDelivery;
  }
  
  public function setStructDelivery($structDelivery)
  {
    $this->structDelivery = $structDelivery;
  }
  
  public function getStructDelivery()
  {
    return $this->structDelivery;
  }
}


class_alias(Notification::class, 'Google_Service_CloudBuild_Notification');
