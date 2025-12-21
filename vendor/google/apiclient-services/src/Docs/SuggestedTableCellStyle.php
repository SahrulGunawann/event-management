<?php


namespace Google\Service\Docs;

class SuggestedTableCellStyle extends \Google\Model
{
  protected $tableCellStyleType = TableCellStyle::class;
  protected $tableCellStyleDataType = '';
  protected $tableCellStyleSuggestionStateType = TableCellStyleSuggestionState::class;
  protected $tableCellStyleSuggestionStateDataType = '';

  
  public function setTableCellStyle(TableCellStyle $tableCellStyle)
  {
    $this->tableCellStyle = $tableCellStyle;
  }
  
  public function getTableCellStyle()
  {
    return $this->tableCellStyle;
  }
  
  public function setTableCellStyleSuggestionState(TableCellStyleSuggestionState $tableCellStyleSuggestionState)
  {
    $this->tableCellStyleSuggestionState = $tableCellStyleSuggestionState;
  }
  
  public function getTableCellStyleSuggestionState()
  {
    return $this->tableCellStyleSuggestionState;
  }
}


class_alias(SuggestedTableCellStyle::class, 'Google_Service_Docs_SuggestedTableCellStyle');
