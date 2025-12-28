<?php


namespace Google\Service\Slides;

class TextElement extends \Google\Model
{
  protected $autoTextType = AutoText::class;
  protected $autoTextDataType = '';
  
  public $endIndex;
  protected $paragraphMarkerType = ParagraphMarker::class;
  protected $paragraphMarkerDataType = '';
  
  public $startIndex;
  protected $textRunType = TextRun::class;
  protected $textRunDataType = '';

  
  public function setAutoText(AutoText $autoText)
  {
    $this->autoText = $autoText;
  }
  
  public function getAutoText()
  {
    return $this->autoText;
  }
  
  public function setEndIndex($endIndex)
  {
    $this->endIndex = $endIndex;
  }
  
  public function getEndIndex()
  {
    return $this->endIndex;
  }
  
  public function setParagraphMarker(ParagraphMarker $paragraphMarker)
  {
    $this->paragraphMarker = $paragraphMarker;
  }
  
  public function getParagraphMarker()
  {
    return $this->paragraphMarker;
  }
  
  public function setStartIndex($startIndex)
  {
    $this->startIndex = $startIndex;
  }
  
  public function getStartIndex()
  {
    return $this->startIndex;
  }
  
  public function setTextRun(TextRun $textRun)
  {
    $this->textRun = $textRun;
  }
  
  public function getTextRun()
  {
    return $this->textRun;
  }
}


class_alias(TextElement::class, 'Google_Service_Slides_TextElement');
