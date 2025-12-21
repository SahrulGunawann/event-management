<?php


namespace Google\Service\CloudSearch;

class TrustedResourceUrlProto extends \Google\Model
{
  
  public $privateDoNotAccessOrElseTrustedResourceUrlWrappedValue;

  
  public function setPrivateDoNotAccessOrElseTrustedResourceUrlWrappedValue($privateDoNotAccessOrElseTrustedResourceUrlWrappedValue)
  {
    $this->privateDoNotAccessOrElseTrustedResourceUrlWrappedValue = $privateDoNotAccessOrElseTrustedResourceUrlWrappedValue;
  }
  
  public function getPrivateDoNotAccessOrElseTrustedResourceUrlWrappedValue()
  {
    return $this->privateDoNotAccessOrElseTrustedResourceUrlWrappedValue;
  }
}


class_alias(TrustedResourceUrlProto::class, 'Google_Service_CloudSearch_TrustedResourceUrlProto');
