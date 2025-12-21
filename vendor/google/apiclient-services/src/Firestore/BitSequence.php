<?php


namespace Google\Service\Firestore;

class BitSequence extends \Google\Model
{
  
  public $bitmap;
  
  public $padding;

  
  public function setBitmap($bitmap)
  {
    $this->bitmap = $bitmap;
  }
  
  public function getBitmap()
  {
    return $this->bitmap;
  }
  
  public function setPadding($padding)
  {
    $this->padding = $padding;
  }
  
  public function getPadding()
  {
    return $this->padding;
  }
}


class_alias(BitSequence::class, 'Google_Service_Firestore_BitSequence');
