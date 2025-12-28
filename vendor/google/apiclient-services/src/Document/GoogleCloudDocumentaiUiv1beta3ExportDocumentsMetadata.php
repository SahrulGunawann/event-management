<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3ExportDocumentsMetadata extends \Google\Collection
{
  protected $collection_key = 'splitExportStats';
  protected $commonMetadataType = GoogleCloudDocumentaiUiv1beta3CommonOperationMetadata::class;
  protected $commonMetadataDataType = '';
  protected $individualExportStatusesType = GoogleCloudDocumentaiUiv1beta3ExportDocumentsMetadataIndividualExportStatus::class;
  protected $individualExportStatusesDataType = 'array';
  protected $splitExportStatsType = GoogleCloudDocumentaiUiv1beta3ExportDocumentsMetadataSplitExportStat::class;
  protected $splitExportStatsDataType = 'array';

  
  public function setCommonMetadata(GoogleCloudDocumentaiUiv1beta3CommonOperationMetadata $commonMetadata)
  {
    $this->commonMetadata = $commonMetadata;
  }
  
  public function getCommonMetadata()
  {
    return $this->commonMetadata;
  }
  
  public function setIndividualExportStatuses($individualExportStatuses)
  {
    $this->individualExportStatuses = $individualExportStatuses;
  }
  
  public function getIndividualExportStatuses()
  {
    return $this->individualExportStatuses;
  }
  
  public function setSplitExportStats($splitExportStats)
  {
    $this->splitExportStats = $splitExportStats;
  }
  
  public function getSplitExportStats()
  {
    return $this->splitExportStats;
  }
}


class_alias(GoogleCloudDocumentaiUiv1beta3ExportDocumentsMetadata::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3ExportDocumentsMetadata');
