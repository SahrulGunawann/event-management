<?php


namespace Google\Service\Testing;

class AndroidRuntimeConfiguration extends \Google\Collection
{
  protected $collection_key = 'orientations';
  protected $localesType = Locale::class;
  protected $localesDataType = 'array';
  protected $orientationsType = Orientation::class;
  protected $orientationsDataType = 'array';

  
  public function setLocales($locales)
  {
    $this->locales = $locales;
  }
  
  public function getLocales()
  {
    return $this->locales;
  }
  
  public function setOrientations($orientations)
  {
    $this->orientations = $orientations;
  }
  
  public function getOrientations()
  {
    return $this->orientations;
  }
}


class_alias(AndroidRuntimeConfiguration::class, 'Google_Service_Testing_AndroidRuntimeConfiguration');
