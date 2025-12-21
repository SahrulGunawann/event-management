<?php


namespace Google\Service\AndroidPublisher;

class OfferTag extends \Google\Model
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


class_alias(OfferTag::class, 'Google_Service_AndroidPublisher_OfferTag');
