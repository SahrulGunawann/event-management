<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta3ImportDocumentsMetadata extends \Google\Collection
{
  protected $collection_key = 'individualImportStatuses';
  protected $commonMetadataType = GoogleCloudDocumentaiV1beta3CommonOperationMetadata::class;
  protected $commonMetadataDataType = '';
  protected $importConfigValidationResultsType = GoogleCloudDocumentaiV1beta3ImportDocumentsMetadataImportConfigValidationResult::class;
  protected $importConfigValidationResultsDataType = 'array';
  protected $individualImportStatusesType = GoogleCloudDocumentaiV1beta3ImportDocumentsMetadataIndividualImportStatus::class;
  protected $individualImportStatusesDataType = 'array';
  
  public $totalDocumentCount;

  
  public function setCommonMetadata(GoogleCloudDocumentaiV1beta3CommonOperationMetadata $commonMetadata)
  {
    $this->commonMetadata = $commonMetadata;
  }
  
  public function getCommonMetadata()
  {
    return $this->commonMetadata;
  }
  
  public function setImportConfigValidationResults($importConfigValidationResults)
  {
    $this->importConfigValidationResults = $importConfigValidationResults;
  }
  
  public function getImportConfigValidationResults()
  {
    return $this->importConfigValidationResults;
  }
  
  public function setIndividualImportStatuses($individualImportStatuses)
  {
    $this->individualImportStatuses = $individualImportStatuses;
  }
  
  public function getIndividualImportStatuses()
  {
    return $this->individualImportStatuses;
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


class_alias(GoogleCloudDocumentaiV1beta3ImportDocumentsMetadata::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta3ImportDocumentsMetadata');
