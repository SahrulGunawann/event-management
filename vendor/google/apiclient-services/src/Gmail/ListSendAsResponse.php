<?php


namespace Google\Service\Gmail;

class ListSendAsResponse extends \Google\Collection
{
  protected $collection_key = 'sendAs';
  protected $sendAsType = SendAs::class;
  protected $sendAsDataType = 'array';

  
  public function setSendAs($sendAs)
  {
    $this->sendAs = $sendAs;
  }
  
  public function getSendAs()
  {
    return $this->sendAs;
  }
}


class_alias(ListSendAsResponse::class, 'Google_Service_Gmail_ListSendAsResponse');
