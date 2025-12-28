<?php


namespace Google\Service\AndroidPublisher;

class PreorderOfferDetails extends \Google\Model
{
  
  public $preorderReleaseTime;

  
  public function setPreorderReleaseTime($preorderReleaseTime)
  {
    $this->preorderReleaseTime = $preorderReleaseTime;
  }
  
  public function getPreorderReleaseTime()
  {
    return $this->preorderReleaseTime;
  }
}


class_alias(PreorderOfferDetails::class, 'Google_Service_AndroidPublisher_PreorderOfferDetails');
