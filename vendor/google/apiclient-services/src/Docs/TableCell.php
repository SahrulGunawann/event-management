<?php


namespace Google\Service\Docs;

class TableCell extends \Google\Collection
{
  protected $collection_key = 'suggestedInsertionIds';
  protected $contentType = StructuralElement::class;
  protected $contentDataType = 'array';
  
  public $endIndex;
  
  public $startIndex;
  
  public $suggestedDeletionIds;
  
  public $suggestedInsertionIds;
  protected $suggestedTableCellStyleChangesType = SuggestedTableCellStyle::class;
  protected $suggestedTableCellStyleChangesDataType = 'map';
  protected $tableCellStyleType = TableCellStyle::class;
  protected $tableCellStyleDataType = '';

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setEndIndex($endIndex)
  {
    $this->endIndex = $endIndex;
  }
  
  public function getEndIndex()
  {
    return $this->endIndex;
  }
  
  public function setStartIndex($startIndex)
  {
    $this->startIndex = $startIndex;
  }
  
  public function getStartIndex()
  {
    return $this->startIndex;
  }
  
  public function setSuggestedDeletionIds($suggestedDeletionIds)
  {
    $this->suggestedDeletionIds = $suggestedDeletionIds;
  }
  
  public function getSuggestedDeletionIds()
  {
    return $this->suggestedDeletionIds;
  }
  
  public function setSuggestedInsertionIds($suggestedInsertionIds)
  {
    $this->suggestedInsertionIds = $suggestedInsertionIds;
  }
  
  public function getSuggestedInsertionIds()
  {
    return $this->suggestedInsertionIds;
  }
  
  public function setSuggestedTableCellStyleChanges($suggestedTableCellStyleChanges)
  {
    $this->suggestedTableCellStyleChanges = $suggestedTableCellStyleChanges;
  }
  
  public function getSuggestedTableCellStyleChanges()
  {
    return $this->suggestedTableCellStyleChanges;
  }
  
  public function setTableCellStyle(TableCellStyle $tableCellStyle)
  {
    $this->tableCellStyle = $tableCellStyle;
  }
  
  public function getTableCellStyle()
  {
    return $this->tableCellStyle;
  }
}


class_alias(TableCell::class, 'Google_Service_Docs_TableCell');
