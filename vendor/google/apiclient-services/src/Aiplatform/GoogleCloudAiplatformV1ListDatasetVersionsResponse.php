<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListDatasetVersionsResponse extends \Google\Collection
{
  protected $collection_key = 'datasetVersions';
  protected $datasetVersionsType = GoogleCloudAiplatformV1DatasetVersion::class;
  protected $datasetVersionsDataType = 'array';
  
  public $nextPageToken;

  
  public function setDatasetVersions($datasetVersions)
  {
    $this->datasetVersions = $datasetVersions;
  }
  
  public function getDatasetVersions()
  {
    return $this->datasetVersions;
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


class_alias(GoogleCloudAiplatformV1ListDatasetVersionsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListDatasetVersionsResponse');
