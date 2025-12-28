<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3ExportDocumentsMetadataSplitExportStat extends \Google\Model
{
  
  public const SPLIT_TYPE_DATASET_SPLIT_TYPE_UNSPECIFIED = 'DATASET_SPLIT_TYPE_UNSPECIFIED';
  
  public const SPLIT_TYPE_DATASET_SPLIT_TRAIN = 'DATASET_SPLIT_TRAIN';
  
  public const SPLIT_TYPE_DATASET_SPLIT_TEST = 'DATASET_SPLIT_TEST';
  
  public const SPLIT_TYPE_DATASET_SPLIT_UNASSIGNED = 'DATASET_SPLIT_UNASSIGNED';
  
  public $splitType;
  
  public $totalDocumentCount;

  
  public function setSplitType($splitType)
  {
    $this->splitType = $splitType;
  }
  
  public function getSplitType()
  {
    return $this->splitType;
  }
  
  public function setTotalDocumentCount($totalDocumentCount)
  {
    $this->totalDocumentCount = $totalDocumentCount;
  }
  
  public function getTotalDocumentCount()
  {
    return $this->totalDocumentCount;
  }
}


class_alias(GoogleCloudDocumentaiUiv1beta3ExportDocumentsMetadataSplitExportStat::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3ExportDocumentsMetadataSplitExportStat');
