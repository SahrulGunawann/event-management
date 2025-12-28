<?php


namespace Google\Service\Forms;

class FileUploadAnswers extends \Google\Collection
{
  protected $collection_key = 'answers';
  protected $answersType = FileUploadAnswer::class;
  protected $answersDataType = 'array';

  
  public function setAnswers($answers)
  {
    $this->answers = $answers;
  }
  
  public function getAnswers()
  {
    return $this->answers;
  }
}


class_alias(FileUploadAnswers::class, 'Google_Service_Forms_FileUploadAnswers');
