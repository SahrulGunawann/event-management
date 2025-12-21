<?php


namespace Google\Service\CloudDomains;

class InitiatePushTransferRequest extends \Google\Model
{
  
  public $tag;

  
  public function setTag($tag)
  {
    $this->tag = $tag;
  }
  
  public function getTag()
  {
    return $this->tag;
  }
}


class_alias(InitiatePushTransferRequest::class, 'Google_Service_CloudDomains_InitiatePushTransferRequest');
