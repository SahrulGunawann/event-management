<?php


namespace Google\Service\Docs;

class SuggestedTableRowStyle extends \Google\Model
{
  protected $tableRowStyleType = TableRowStyle::class;
  protected $tableRowStyleDataType = '';
  protected $tableRowStyleSuggestionStateType = TableRowStyleSuggestionState::class;
  protected $tableRowStyleSuggestionStateDataType = '';

  
  public function setTableRowStyle(TableRowStyle $tableRowStyle)
  {
    $this->tableRowStyle = $tableRowStyle;
  }
  
  public function getTableRowStyle()
  {
    return $this->tableRowStyle;
  }
  
  public function setTableRowStyleSuggestionState(TableRowStyleSuggestionState $tableRowStyleSuggestionState)
  {
    $this->tableRowStyleSuggestionState = $tableRowStyleSuggestionState;
  }
  
  public function getTableRowStyleSuggestionState()
  {
    return $this->tableRowStyleSuggestionState;
  }
}


class_alias(SuggestedTableRowStyle::class, 'Google_Service_Docs_SuggestedTableRowStyle');
