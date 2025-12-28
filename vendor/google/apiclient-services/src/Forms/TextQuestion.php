<?php


namespace Google\Service\Forms;

class TextQuestion extends \Google\Model
{
  
  public $paragraph;

  
  public function setParagraph($paragraph)
  {
    $this->paragraph = $paragraph;
  }
  
  public function getParagraph()
  {
    return $this->paragraph;
  }
}


class_alias(TextQuestion::class, 'Google_Service_Forms_TextQuestion');
