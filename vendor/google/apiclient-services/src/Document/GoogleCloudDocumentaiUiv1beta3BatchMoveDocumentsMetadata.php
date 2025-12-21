<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3BatchMoveDocumentsMetadata extends \Google\Collection
{
  
  public const DEST_DATASET_TYPE_DATASET_SPLIT_TYPE_UNSPECIFIED = 'DATASET_SPLIT_TYPE_UNSPECIFIED';
  
  public const DEST_DATASET_TYPE_DATASET_SPLIT_TRAIN = 'DATASET_SPLIT_TRAIN';
  
  public const DEST_DATASET_TYPE_DATASET_SPLIT_TEST = 'DATASET_SPLIT_TEST';
  
  public const DEST_DATASET_TYPE_DATASET_SPLIT_UNASSIGNED = 'DATASET_SPLIT_UNASSIGNED';
  
  public const DEST_SPLIT_TYPE_DATASET_SPLIT_TYPE_UNSPECIFIED = 'DATASET_SPLIT_TYPE_UNSPECIFIED';
  
  public const DEST_SPLIT_TYPE_DATASET_SPLIT_TRAIN = 'DATASET_SPLIT_TRAIN';
  
  public const DEST_SPLIT_TYPE_DATASET_SPLIT_TEST = 'DATASET_SPLIT_TEST';
  
  public const DEST_SPLIT_TYPE_DATASET_SPLIT_UNASSIGNED = 'DATASET_SPLIT_UNASSIGNED';
  protected $collection_key = 'individualBatchMoveStatuses';
  protected $commonMetadataType = GoogleCloudDocumentaiUiv1beta3CommonOperationMetadata::class;
  protected $commonMetadataDataType = '';
  
  public $destDatasetType;
  
  public $destSplitType;
  protected $individualBatchMoveStatusesType = GoogleCloudDocumentaiUiv1beta3BatchMoveDocumentsMetadataIndividualBatchMoveStatus::class;
  protected $individualBatchMoveStatusesDataType = 'array';

  
  public function setCommonMetadata(GoogleCloudDocumentaiUiv1beta3CommonOperationMetadata $commonMetadata)
  {
    $this->commonMetadata = $commonMetadata;
  }
  
  public function getCommonMetadata()
  {
    return $this->commonMetadata;
  }
  
  public function setDestDatasetType($destDatasetType)
  {
    $this->destDatasetType = $destDatasetType;
  }
  
  public function getDestDatasetType()
  {
    return $this->destDatasetType;
  }
  
  public function setDestSplitType($destSplitType)
  {
    $this->destSplitType = $destSplitType;
  }
  
  public function getDestSplitType()
  {
    return $this->destSplitType;
  }
  
  public function setIndividualBatchMoveStatuses($individualBatchMoveStatuses)
  {
    $this->individualBatchMoveStatuses = $individualBatchMoveStatuses;
  }
  
  public function getIndividualBatchMoveStatuses()
  {
    return $this->individualBatchMoveStatuses;
  }
}


class_alias(GoogleCloudDocumentaiUiv1beta3BatchMoveDocumentsMetadata::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3BatchMoveDocumentsMetadata');
