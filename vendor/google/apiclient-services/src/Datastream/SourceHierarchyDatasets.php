<?php


namespace Google\Service\Datastream;

class SourceHierarchyDatasets extends \Google\Model
{
  protected $datasetTemplateType = DatasetTemplate::class;
  protected $datasetTemplateDataType = '';
  
  public $projectId;

  
  public function setDatasetTemplate(DatasetTemplate $datasetTemplate)
  {
    $this->datasetTemplate = $datasetTemplate;
  }
  
  public function getDatasetTemplate()
  {
    return $this->datasetTemplate;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
}


class_alias(SourceHierarchyDatasets::class, 'Google_Service_Datastream_SourceHierarchyDatasets');
