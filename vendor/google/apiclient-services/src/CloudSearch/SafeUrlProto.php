<?php


namespace Google\Service\CloudSearch;

class SafeUrlProto extends \Google\Model
{
  
  public $privateDoNotAccessOrElseSafeUrlWrappedValue;

  
  public function setPrivateDoNotAccessOrElseSafeUrlWrappedValue($privateDoNotAccessOrElseSafeUrlWrappedValue)
  {
    $this->privateDoNotAccessOrElseSafeUrlWrappedValue = $privateDoNotAccessOrElseSafeUrlWrappedValue;
  }
  
  public function getPrivateDoNotAccessOrElseSafeUrlWrappedValue()
  {
    return $this->privateDoNotAccessOrElseSafeUrlWrappedValue;
  }
}


class_alias(SafeUrlProto::class, 'Google_Service_CloudSearch_SafeUrlProto');
