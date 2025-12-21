<?php


namespace Google\Service\Ideahub;

class GoogleSearchIdeahubV1alphaListAvailableLocalesResponse extends \Google\Collection
{
  protected $collection_key = 'availableLocales';
  protected $availableLocalesType = GoogleSearchIdeahubV1alphaAvailableLocale::class;
  protected $availableLocalesDataType = 'array';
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


class_alias(GoogleSearchIdeahubV1alphaListAvailableLocalesResponse::class, 'Google_Service_Ideahub_GoogleSearchIdeahubV1alphaListAvailableLocalesResponse');
