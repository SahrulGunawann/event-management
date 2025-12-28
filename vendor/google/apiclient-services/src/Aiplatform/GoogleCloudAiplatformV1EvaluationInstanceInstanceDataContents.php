<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EvaluationInstanceInstanceDataContents extends \Google\Collection
{
  protected $collection_key = 'contents';
  protected $contentsType = GoogleCloudAiplatformV1Content::class;
  protected $contentsDataType = 'array';

  
  public function setContents($contents)
  {
    $this->contents = $contents;
  }
  
  public function getContents()
  {
    return $this->contents;
  }
}


class_alias(GoogleCloudAiplatformV1EvaluationInstanceInstanceDataContents::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EvaluationInstanceInstanceDataContents');
