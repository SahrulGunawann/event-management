<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListRagFilesResponse extends \Google\Collection
{
  protected $collection_key = 'ragFiles';
  
  public $nextPageToken;
  protected $ragFilesType = GoogleCloudAiplatformV1RagFile::class;
  protected $ragFilesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRagFiles($ragFiles)
  {
    $this->ragFiles = $ragFiles;
  }
  
  public function getRagFiles()
  {
    return $this->ragFiles;
  }
}


class_alias(GoogleCloudAiplatformV1ListRagFilesResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListRagFilesResponse');
