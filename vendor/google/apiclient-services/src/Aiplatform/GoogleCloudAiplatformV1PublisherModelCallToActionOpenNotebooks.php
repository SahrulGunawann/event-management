<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PublisherModelCallToActionOpenNotebooks extends \Google\Collection
{
  protected $collection_key = 'notebooks';
  protected $notebooksType = GoogleCloudAiplatformV1PublisherModelCallToActionRegionalResourceReferences::class;
  protected $notebooksDataType = 'array';

  
  public function setNotebooks($notebooks)
  {
    $this->notebooks = $notebooks;
  }
  
  public function getNotebooks()
  {
    return $this->notebooks;
  }
}


class_alias(GoogleCloudAiplatformV1PublisherModelCallToActionOpenNotebooks::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PublisherModelCallToActionOpenNotebooks');
