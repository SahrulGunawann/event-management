<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataProfileSpecPostScanActions extends \Google\Model
{
  protected $bigqueryExportType = GoogleCloudDataplexV1DataProfileSpecPostScanActionsBigQueryExport::class;
  protected $bigqueryExportDataType = '';

  
  public function setBigqueryExport(GoogleCloudDataplexV1DataProfileSpecPostScanActionsBigQueryExport $bigqueryExport)
  {
    $this->bigqueryExport = $bigqueryExport;
  }
  
  public function getBigqueryExport()
  {
    return $this->bigqueryExport;
  }
}


class_alias(GoogleCloudDataplexV1DataProfileSpecPostScanActions::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataProfileSpecPostScanActions');
