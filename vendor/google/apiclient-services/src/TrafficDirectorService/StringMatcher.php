<?php


namespace Google\Service\TrafficDirectorService;

class StringMatcher extends \Google\Model
{
  
  public $contains;
  protected $customType = TypedExtensionConfig::class;
  protected $customDataType = '';
  
  public $exact;
  
  public $ignoreCase;
  
  public $prefix;
  protected $safeRegexType = RegexMatcher::class;
  protected $safeRegexDataType = '';
  
  public $suffix;

  
  public function setContains($contains)
  {
    $this->contains = $contains;
  }
  
  public function getContains()
  {
    return $this->contains;
  }
  
  public function setCustom(TypedExtensionConfig $custom)
  {
    $this->custom = $custom;
  }
  
  public function getCustom()
  {
    return $this->custom;
  }
  
  public function setExact($exact)
  {
    $this->exact = $exact;
  }
  
  public function getExact()
  {
    return $this->exact;
  }
  
  public function setIgnoreCase($ignoreCase)
  {
    $this->ignoreCase = $ignoreCase;
  }
  
  public function getIgnoreCase()
  {
    return $this->ignoreCase;
  }
  
  public function setPrefix($prefix)
  {
    $this->prefix = $prefix;
  }
  
  public function getPrefix()
  {
    return $this->prefix;
  }
  
  public function setSafeRegex(RegexMatcher $safeRegex)
  {
    $this->safeRegex = $safeRegex;
  }
  
  public function getSafeRegex()
  {
    return $this->safeRegex;
  }
  
  public function setSuffix($suffix)
  {
    $this->suffix = $suffix;
  }
  
  public function getSuffix()
  {
    return $this->suffix;
  }
}


class_alias(StringMatcher::class, 'Google_Service_TrafficDirectorService_StringMatcher');
