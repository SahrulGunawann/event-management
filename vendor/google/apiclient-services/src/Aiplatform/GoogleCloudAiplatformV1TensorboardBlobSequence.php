<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1TensorboardBlobSequence extends \Google\Collection
{
  protected $collection_key = 'values';
  protected $valuesType = GoogleCloudAiplatformV1TensorboardBlob::class;
  protected $valuesDataType = 'array';

  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(GoogleCloudAiplatformV1TensorboardBlobSequence::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1TensorboardBlobSequence');
