<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AdvancedCompleteQueryResponsePersonSuggestion extends \Google\Model
{
  
  public const PERSON_TYPE_PERSON_TYPE_UNSPECIFIED = 'PERSON_TYPE_UNSPECIFIED';
  
  public const PERSON_TYPE_CLOUD_IDENTITY = 'CLOUD_IDENTITY';
  
  public const PERSON_TYPE_THIRD_PARTY_IDENTITY = 'THIRD_PARTY_IDENTITY';
  
  public $dataStore;
  
  public $destinationUri;
  
  public $displayPhotoUri;
  protected $documentType = GoogleCloudDiscoveryengineV1Document::class;
  protected $documentDataType = '';
  
  public $personType;
  
  public $score;
  
  public $suggestion;

  
  public function setDataStore($dataStore)
  {
    $this->dataStore = $dataStore;
  }
  
  public function getDataStore()
  {
    return $this->dataStore;
  }
  
  public function setDestinationUri($destinationUri)
  {
    $this->destinationUri = $destinationUri;
  }
  
  public function getDestinationUri()
  {
    return $this->destinationUri;
  }
  
  public function setDisplayPhotoUri($displayPhotoUri)
  {
    $this->displayPhotoUri = $displayPhotoUri;
  }
  
  public function getDisplayPhotoUri()
  {
    return $this->displayPhotoUri;
  }
  
  public function setDocument(GoogleCloudDiscoveryengineV1Document $document)
  {
    $this->document = $document;
  }
  
  public function getDocument()
  {
    return $this->document;
  }
  
  public function setPersonType($personType)
  {
    $this->personType = $personType;
  }
  
  public function getPersonType()
  {
    return $this->personType;
  }
  public function setScore($score)
  {
    $this->score = $score;
  }
  public function getScore()
  {
    return $this->score;
  }
  
  public function setSuggestion($suggestion)
  {
    $this->suggestion = $suggestion;
  }
  
  public function getSuggestion()
  {
    return $this->suggestion;
  }
}


class_alias(GoogleCloudDiscoveryengineV1AdvancedCompleteQueryResponsePersonSuggestion::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AdvancedCompleteQueryResponsePersonSuggestion');
