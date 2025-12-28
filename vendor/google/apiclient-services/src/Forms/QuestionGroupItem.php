<?php


namespace Google\Service\Forms;

class QuestionGroupItem extends \Google\Collection
{
  protected $collection_key = 'questions';
  protected $gridType = Grid::class;
  protected $gridDataType = '';
  protected $imageType = Image::class;
  protected $imageDataType = '';
  protected $questionsType = Question::class;
  protected $questionsDataType = 'array';

  
  public function setGrid(Grid $grid)
  {
    $this->grid = $grid;
  }
  
  public function getGrid()
  {
    return $this->grid;
  }
  
  public function setImage(Image $image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setQuestions($questions)
  {
    $this->questions = $questions;
  }
  
  public function getQuestions()
  {
    return $this->questions;
  }
}


class_alias(QuestionGroupItem::class, 'Google_Service_Forms_QuestionGroupItem');
