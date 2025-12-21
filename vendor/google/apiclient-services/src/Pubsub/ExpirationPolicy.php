<?php


namespace Google\Service\Pubsub;

class ExpirationPolicy extends \Google\Model
{
  
  public $ttl;

  
  public function setTtl($ttl)
  {
    $this->ttl = $ttl;
  }
  
  public function getTtl()
  {
    return $this->ttl;
  }
}


class_alias(ExpirationPolicy::class, 'Google_Service_Pubsub_ExpirationPolicy');
