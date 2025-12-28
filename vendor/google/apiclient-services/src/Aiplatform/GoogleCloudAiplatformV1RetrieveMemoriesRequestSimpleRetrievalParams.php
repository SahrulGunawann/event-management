<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RetrieveMemoriesRequestSimpleRetrievalParams extends \Google\Model
{
  
  public $pageSize;
  
  public $pageToken;

  
  public function setPageSize($pageSize)
  {
    $this->pageSize = $pageSize;
  }
  
  public function getPageSize()
  {
    return $this->pageSize;
  }
  
  public function setPageToken($pageToken)
  {
    $this->pageToken = $pageToken;
  }
  
  public function getPageToken()
  {
    return $this->pageToken;
  }
}


class_alias(GoogleCloudAiplatformV1RetrieveMemoriesRequestSimpleRetrievalParams::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RetrieveMemoriesRequestSimpleRetrievalParams');
