<?php


namespace Google\Service\Books;

class VolumeannotationContentRanges extends \Google\Model
{
  protected $cfiRangeType = BooksAnnotationsRange::class;
  protected $cfiRangeDataType = '';
  
  public $contentVersion;
  protected $gbImageRangeType = BooksAnnotationsRange::class;
  protected $gbImageRangeDataType = '';
  protected $gbTextRangeType = BooksAnnotationsRange::class;
  protected $gbTextRangeDataType = '';

  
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
}


class_alias(VolumeannotationContentRanges::class, 'Google_Service_Books_VolumeannotationContentRanges');
