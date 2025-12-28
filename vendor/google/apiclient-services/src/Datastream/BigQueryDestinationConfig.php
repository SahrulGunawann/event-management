<?php


namespace Google\Service\Datastream;

class BigQueryDestinationConfig extends \Google\Model
{
  protected $appendOnlyType = AppendOnly::class;
  protected $appendOnlyDataType = '';
  protected $blmtConfigType = BlmtConfig::class;
  protected $blmtConfigDataType = '';
  
  public $dataFreshness;
  protected $mergeType = Merge::class;
  protected $mergeDataType = '';
  protected $singleTargetDatasetType = SingleTargetDataset::class;
  protected $singleTargetDatasetDataType = '';
  protected $sourceHierarchyDatasetsType = SourceHierarchyDatasets::class;
  protected $sourceHierarchyDatasetsDataType = '';

  
  public function setAppendOnly(AppendOnly $appendOnly)
  {
    $this->appendOnly = $appendOnly;
  }
  
  public function getAppendOnly()
  {
    return $this->appendOnly;
  }
  
  public function setBlmtConfig(BlmtConfig $blmtConfig)
  {
    $this->blmtConfig = $blmtConfig;
  }
  
  public function getBlmtConfig()
  {
    return $this->blmtConfig;
  }
  
  public function setDataFreshness($dataFreshness)
  {
    $this->dataFreshness = $dataFreshness;
  }
  
  public function getDataFreshness()
  {
    return $this->dataFreshness;
  }
  
  public function setMerge(Merge $merge)
  {
    $this->merge = $merge;
  }
  
  public function getMerge()
  {
    return $this->merge;
  }
  
  public function setSingleTargetDataset(SingleTargetDataset $singleTargetDataset)
  {
    $this->singleTargetDataset = $singleTargetDataset;
  }
  
  public function getSingleTargetDataset()
  {
    return $this->singleTargetDataset;
  }
  
  public function setSourceHierarchyDatasets(SourceHierarchyDatasets $sourceHierarchyDatasets)
  {
    $this->sourceHierarchyDatasets = $sourceHierarchyDatasets;
  }
  
  public function getSourceHierarchyDatasets()
  {
    return $this->sourceHierarchyDatasets;
  }
}


class_alias(BigQueryDestinationConfig::class, 'Google_Service_Datastream_BigQueryDestinationConfig');
