<?php


namespace Google\Service\HangoutsChat;

class Dialog extends \Google\Model
{
  protected $bodyType = GoogleAppsCardV1Card::class;
  protected $bodyDataType = '';

  
  public function setBody(GoogleAppsCardV1Card $body)
  {
    $this->body = $body;
  }
  
  public function getBody()
  {
    return $this->body;
  }
}


class_alias(Dialog::class, 'Google_Service_HangoutsChat_Dialog');
