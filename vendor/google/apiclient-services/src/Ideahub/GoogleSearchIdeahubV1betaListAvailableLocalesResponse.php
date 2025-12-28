<?php


namespace Google\Service\Ideahub;

class GoogleSearchIdeahubV1betaListAvailableLocalesResponse extends \Google\Collection
{
  protected $collection_key = 'availableLocales';
  protected $availableLocalesType = GoogleSearchIdeahubV1betaAvailableLocale::class;
  protected $availableLocalesDataType = 'array';
  public $availableLocales;
  
  public $nextPageToken;

  
  public function setAvailableLocales($availableLocales)
  {
    $this->availableLocales = $availableLocales;
  }
  
  public function getAvailableLocales()
  {
    return $this->availableLocales;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleSearchIdeahubV1betaListAvailableLocalesResponse::class, 'Google_Service_Ideahub_GoogleSearchIdeahubV1betaListAvailableLocalesResponse');
