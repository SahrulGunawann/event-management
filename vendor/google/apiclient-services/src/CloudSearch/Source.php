<?php


namespace Google\Service\CloudSearch;

class Source extends \Google\Model
{
  public const PREDEFINED_SOURCE_NONE = 'NONE';
  
  public const PREDEFINED_SOURCE_QUERY_HISTORY = 'QUERY_HISTORY';
  
  public const PREDEFINED_SOURCE_PERSON = 'PERSON';
  public const PREDEFINED_SOURCE_GOOGLE_DRIVE = 'GOOGLE_DRIVE';
  public const PREDEFINED_SOURCE_GOOGLE_GMAIL = 'GOOGLE_GMAIL';
  public const PREDEFINED_SOURCE_GOOGLE_SITES = 'GOOGLE_SITES';
  public const PREDEFINED_SOURCE_GOOGLE_GROUPS = 'GOOGLE_GROUPS';
  public const PREDEFINED_SOURCE_GOOGLE_CALENDAR = 'GOOGLE_CALENDAR';
  public const PREDEFINED_SOURCE_GOOGLE_KEEP = 'GOOGLE_KEEP';
  
  public $name;
  
  public $predefinedSource;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPredefinedSource($predefinedSource)
  {
    $this->predefinedSource = $predefinedSource;
  }
  
  public function getPredefinedSource()
  {
    return $this->predefinedSource;
  }
}


class_alias(Source::class, 'Google_Service_CloudSearch_Source');
