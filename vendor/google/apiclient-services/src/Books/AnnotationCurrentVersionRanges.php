<?php


namespace Google\Service\Books;

class AnnotationCurrentVersionRanges extends \Google\Model
{
  protected $cfiRangeType = BooksAnnotationsRange::class;
  protected $cfiRangeDataType = '';
  
  public $contentVersion;
  protected $gbImageRangeType = BooksAnnotationsRange::class;
  protected $gbImageRangeDataType = '';
  protected $gbTextRangeType = BooksAnnotationsRange::class;
  protected $gbTextRangeDataType = '';
  protected $imageCfiRangeType = BooksAnnotationsRange::class;
  protected $imageCfiRangeDataType = '';

  
  public function setCfiRange(BooksAnnotationsRange $cfiRange)
  {
    $this->cfiRange = $cfiRange;
  }
  
  public function getCfiRange()
  {
    return $this->cfiRange;
  }
  
  public function setContentVersion($contentVersion)
  {
    $this->contentVersion = $contentVersion;
  }
  
  public function getContentVersion()
  {
    return $this->contentVersion;
  }
  
  public function setGbImageRange(BooksAnnotationsRange $gbImageRange)
  {
    $this->gbImageRange = $gbImageRange;
  }
  
  public function getGbImageRange()
  {
    return $this->gbImageRange;
  }
  
  public function setGbTextRange(BooksAnnotationsRange $gbTextRange)
  {
    $this->gbTextRange = $gbTextRange;
  }
  
  public function getGbTextRange()
  {
    return $this->gbTextRange;
  }
  
  public function setImageCfiRange(BooksAnnotationsRange $imageCfiRange)
  {
    $this->imageCfiRange = $imageCfiRange;
  }
  
  public function getImageCfiRange()
  {
    return $this->imageCfiRange;
  }
}


class_alias(AnnotationCurrentVersionRanges::class, 'Google_Service_Books_AnnotationCurrentVersionRanges');
