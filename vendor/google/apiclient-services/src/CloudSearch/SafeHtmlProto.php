<?php


namespace Google\Service\CloudSearch;

class SafeHtmlProto extends \Google\Model
{
  
  public $privateDoNotAccessOrElseSafeHtmlWrappedValue;

  
  public function setPrivateDoNotAccessOrElseSafeHtmlWrappedValue($privateDoNotAccessOrElseSafeHtmlWrappedValue)
  {
    $this->privateDoNotAccessOrElseSafeHtmlWrappedValue = $privateDoNotAccessOrElseSafeHtmlWrappedValue;
  }
  
  public function getPrivateDoNotAccessOrElseSafeHtmlWrappedValue()
  {
    return $this->privateDoNotAccessOrElseSafeHtmlWrappedValue;
  }
}


class_alias(SafeHtmlProto::class, 'Google_Service_CloudSearch_SafeHtmlProto');
