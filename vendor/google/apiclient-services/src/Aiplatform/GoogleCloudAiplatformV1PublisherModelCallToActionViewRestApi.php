<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PublisherModelCallToActionViewRestApi extends \Google\Collection
{
  protected $collection_key = 'documentations';
  protected $documentationsType = GoogleCloudAiplatformV1PublisherModelDocumentation::class;
  protected $documentationsDataType = 'array';
  
  public $title;

  
  public function setDocumentations($documentations)
  {
    $this->documentations = $documentations;
  }
  
  public function getDocumentations()
  {
    return $this->documentations;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(GoogleCloudAiplatformV1PublisherModelCallToActionViewRestApi::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PublisherModelCallToActionViewRestApi');
