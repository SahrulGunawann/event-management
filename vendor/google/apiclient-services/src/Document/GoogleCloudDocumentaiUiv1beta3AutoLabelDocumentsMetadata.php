<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3AutoLabelDocumentsMetadata extends \Google\Collection
{
  protected $collection_key = 'individualAutoLabelStatuses';
  protected $commonMetadataType = GoogleCloudDocumentaiUiv1beta3CommonOperationMetadata::class;
  protected $commonMetadataDataType = '';
  protected $individualAutoLabelStatusesType = GoogleCloudDocumentaiUiv1beta3AutoLabelDocumentsMetadataIndividualAutoLabelStatus::class;
  protected $individualAutoLabelStatusesDataType = 'array';
  
  public $totalDocumentCount;

  
  public function setCommonMetadata(GoogleCloudDocumentaiUiv1beta3CommonOperationMetadata $commonMetadata)
  {
    $this->commonMetadata = $commonMetadata;
  }
  
  public function getCommonMetadata()
  {
    return $this->commonMetadata;
  }
  
  public function setIndividualAutoLabelStatuses($individualAutoLabelStatuses)
  {
    $this->individualAutoLabelStatuses = $individualAutoLabelStatuses;
  }
  
  public function getIndividualAutoLabelStatuses()
  {
    return $this->individualAutoLabelStatuses;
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


class_alias(GoogleCloudDocumentaiUiv1beta3AutoLabelDocumentsMetadata::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3AutoLabelDocumentsMetadata');
