<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1p2alpha1ImportDataOperationResponse extends \Google\Model
{
  
  public $dataset;
  
  public $importCount;
  
  public $totalCount;

  
  public function setDataset($dataset)
  {
    $this->dataset = $dataset;
  }
  
  public function getDataset()
  {
    return $this->dataset;
  }
  
  public function setImportCount($importCount)
  {
    $this->importCount = $importCount;
  }
  
  public function getImportCount()
  {
    return $this->importCount;
  }
  
  public function setTotalCount($totalCount)
  {
    $this->totalCount = $totalCount;
  }
  
  public function getTotalCount()
  {
    return $this->totalCount;
  }
}


class_alias(GoogleCloudDatalabelingV1p2alpha1ImportDataOperationResponse::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1p2alpha1ImportDataOperationResponse');
