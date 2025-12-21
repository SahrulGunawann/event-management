<?php


namespace Google\Service\Forms;

class QuestionItem extends \Google\Model
{
  protected $imageType = Image::class;
  protected $imageDataType = '';
  protected $questionType = Question::class;
  protected $questionDataType = '';

  
  public function setImage(Image $image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setQuestion(Question $question)
  {
    $this->question = $question;
  }
  
  public function getQuestion()
  {
    return $this->question;
  }
}


class_alias(QuestionItem::class, 'Google_Service_Forms_QuestionItem');
