<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EntityIdSelector extends \Google\Model
{
  protected $csvSourceType = GoogleCloudAiplatformV1CsvSource::class;
  protected $csvSourceDataType = '';
  
  public $entityIdField;

  
  public function setCsvSource(GoogleCloudAiplatformV1CsvSource $csvSource)
  {
    $this->csvSource = $csvSource;
  }
  
  public function getCsvSource()
  {
    return $this->csvSource;
  }
  
  public function setEntityIdField($entityIdField)
  {
    $this->entityIdField = $entityIdField;
  }
  
  public function getEntityIdField()
  {
    return $this->entityIdField;
  }
}


class_alias(GoogleCloudAiplatformV1EntityIdSelector::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EntityIdSelector');
