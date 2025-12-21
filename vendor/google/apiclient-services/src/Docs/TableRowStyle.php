<?php


namespace Google\Service\Docs;

class TableRowStyle extends \Google\Model
{
  protected $minRowHeightType = Dimension::class;
  protected $minRowHeightDataType = '';
  
  public $preventOverflow;
  
  public $tableHeader;

  
  public function setMinRowHeight(Dimension $minRowHeight)
  {
    $this->minRowHeight = $minRowHeight;
  }
  
  public function getMinRowHeight()
  {
    return $this->minRowHeight;
  }
  
  public function setPreventOverflow($preventOverflow)
  {
    $this->preventOverflow = $preventOverflow;
  }
  
  public function getPreventOverflow()
  {
    return $this->preventOverflow;
  }
  
  public function setTableHeader($tableHeader)
  {
    $this->tableHeader = $tableHeader;
  }
  
  public function getTableHeader()
  {
    return $this->tableHeader;
  }
}


class_alias(TableRowStyle::class, 'Google_Service_Docs_TableRowStyle');
