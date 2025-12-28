<?php


namespace Google\Service\Docs;

class TableStyle extends \Google\Collection
{
  protected $collection_key = 'tableColumnProperties';
  protected $tableColumnPropertiesType = TableColumnProperties::class;
  protected $tableColumnPropertiesDataType = 'array';

  
  public function setTableColumnProperties($tableColumnProperties)
  {
    $this->tableColumnProperties = $tableColumnProperties;
  }
  
  public function getTableColumnProperties()
  {
    return $this->tableColumnProperties;
  }
}


class_alias(TableStyle::class, 'Google_Service_Docs_TableStyle');
