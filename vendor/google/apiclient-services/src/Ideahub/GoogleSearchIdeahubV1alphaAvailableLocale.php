<?php


namespace Google\Service\Ideahub;

class GoogleSearchIdeahubV1alphaAvailableLocale extends \Google\Model
{
  public $locale;
  public $name;

  public function setLocale($locale)
  {
    $this->locale = $locale;
  }
  public function getLocale()
  {
    return $this->locale;
  }
  public function setName($name)
  {
    $this->name = $name;
  }
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleSearchIdeahubV1alphaAvailableLocale::class, 'Google_Service_Ideahub_GoogleSearchIdeahubV1alphaAvailableLocale');
