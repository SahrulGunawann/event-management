<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RagChunkPageSpan extends \Google\Model
{
  
  public $firstPage;
  
  public $lastPage;

  
  public function setFirstPage($firstPage)
  {
    $this->firstPage = $firstPage;
  }
  
  public function getFirstPage()
  {
    return $this->firstPage;
  }
  
  public function setLastPage($lastPage)
  {
    $this->lastPage = $lastPage;
  }
  
  public function getLastPage()
  {
    return $this->lastPage;
  }
}


class_alias(GoogleCloudAiplatformV1RagChunkPageSpan::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RagChunkPageSpan');
