<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPromptSpecPartList extends \Google\Collection
{
  protected $collection_key = 'parts';
  protected $partsType = GoogleCloudAiplatformV1Part::class;
  protected $partsDataType = 'array';

  
  public function setParts($parts)
  {
    $this->parts = $parts;
  }
  
  public function getParts()
  {
    return $this->parts;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaPromptSpecPartList::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPromptSpecPartList');
