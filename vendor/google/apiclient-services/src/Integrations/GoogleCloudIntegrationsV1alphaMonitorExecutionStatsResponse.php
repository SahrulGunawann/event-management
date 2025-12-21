<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaMonitorExecutionStatsResponse extends \Google\Model
{
  protected $aplosSeriesListDataType = EnterpriseCrmCardsTemplatesAplosSeriesListData::class;
  protected $aplosSeriesListDataDataType = '';
  protected $tableDataType = EnterpriseCrmCardsTabularData::class;
  protected $tableDataDataType = '';

  
  public function setAplosSeriesListData(EnterpriseCrmCardsTemplatesAplosSeriesListData $aplosSeriesListData)
  {
    $this->aplosSeriesListData = $aplosSeriesListData;
  }
  
  public function getAplosSeriesListData()
  {
    return $this->aplosSeriesListData;
  }
  
  public function setTableData(EnterpriseCrmCardsTabularData $tableData)
  {
    $this->tableData = $tableData;
  }
  
  public function getTableData()
  {
    return $this->tableData;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaMonitorExecutionStatsResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaMonitorExecutionStatsResponse');
