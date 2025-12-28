<?php


namespace Google\Service\Forms;

class Grid extends \Google\Model
{
  protected $columnsType = ChoiceQuestion::class;
  protected $columnsDataType = '';
  
  public $shuffleQuestions;

  
  public function setColumns(ChoiceQuestion $columns)
  {
    $this->columns = $columns;
  }
  
  public function getColumns()
  {
    return $this->columns;
  }
  
  public function setShuffleQuestions($shuffleQuestions)
  {
    $this->shuffleQuestions = $shuffleQuestions;
  }
  
  public function getShuffleQuestions()
  {
    return $this->shuffleQuestions;
  }
}


class_alias(Grid::class, 'Google_Service_Forms_Grid');
