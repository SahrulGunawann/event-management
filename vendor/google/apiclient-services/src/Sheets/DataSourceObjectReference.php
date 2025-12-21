<?php


namespace Google\Service\Sheets;

class DataSourceObjectReference extends \Google\Model
{
  
  public $chartId;
  protected $dataSourceFormulaCellType = GridCoordinate::class;
  protected $dataSourceFormulaCellDataType = '';
  protected $dataSourcePivotTableAnchorCellType = GridCoordinate::class;
  protected $dataSourcePivotTableAnchorCellDataType = '';
  protected $dataSourceTableAnchorCellType = GridCoordinate::class;
  protected $dataSourceTableAnchorCellDataType = '';
  
  public $sheetId;

  
  public function setChartId($chartId)
  {
    $this->chartId = $chartId;
  }
  
  public function getChartId()
  {
    return $this->chartId;
  }
  
  public function setDataSourceFormulaCell(GridCoordinate $dataSourceFormulaCell)
  {
    $this->dataSourceFormulaCell = $dataSourceFormulaCell;
  }
  
  public function getDataSourceFormulaCell()
  {
    return $this->dataSourceFormulaCell;
  }
  
  public function setDataSourcePivotTableAnchorCell(GridCoordinate $dataSourcePivotTableAnchorCell)
  {
    $this->dataSourcePivotTableAnchorCell = $dataSourcePivotTableAnchorCell;
  }
  
  public function getDataSourcePivotTableAnchorCell()
  {
    return $this->dataSourcePivotTableAnchorCell;
  }
  
  public function setDataSourceTableAnchorCell(GridCoordinate $dataSourceTableAnchorCell)
  {
    $this->dataSourceTableAnchorCell = $dataSourceTableAnchorCell;
  }
  
  public function getDataSourceTableAnchorCell()
  {
    return $this->dataSourceTableAnchorCell;
  }
  
  public function setSheetId($sheetId)
  {
    $this->sheetId = $sheetId;
  }
  
  public function getSheetId()
  {
    return $this->sheetId;
  }
}


class_alias(DataSourceObjectReference::class, 'Google_Service_Sheets_DataSourceObjectReference');
