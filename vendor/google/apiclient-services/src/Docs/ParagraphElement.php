<?php


namespace Google\Service\Docs;

class ParagraphElement extends \Google\Model
{
  protected $autoTextType = AutoText::class;
  protected $autoTextDataType = '';
  protected $columnBreakType = ColumnBreak::class;
  protected $columnBreakDataType = '';
  
  public $endIndex;
  protected $equationType = Equation::class;
  protected $equationDataType = '';
  protected $footnoteReferenceType = FootnoteReference::class;
  protected $footnoteReferenceDataType = '';
  protected $horizontalRuleType = HorizontalRule::class;
  protected $horizontalRuleDataType = '';
  protected $inlineObjectElementType = InlineObjectElement::class;
  protected $inlineObjectElementDataType = '';
  protected $pageBreakType = PageBreak::class;
  protected $pageBreakDataType = '';
  protected $personType = Person::class;
  protected $personDataType = '';
  protected $richLinkType = RichLink::class;
  protected $richLinkDataType = '';
  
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
  
  public function setColumnBreak(ColumnBreak $columnBreak)
  {
    $this->columnBreak = $columnBreak;
  }
  
  public function getColumnBreak()
  {
    return $this->columnBreak;
  }
  
  public function setEndIndex($endIndex)
  {
    $this->endIndex = $endIndex;
  }
  
  public function getEndIndex()
  {
    return $this->endIndex;
  }
  
  public function setEquation(Equation $equation)
  {
    $this->equation = $equation;
  }
  
  public function getEquation()
  {
    return $this->equation;
  }
  
  public function setFootnoteReference(FootnoteReference $footnoteReference)
  {
    $this->footnoteReference = $footnoteReference;
  }
  
  public function getFootnoteReference()
  {
    return $this->footnoteReference;
  }
  
  public function setHorizontalRule(HorizontalRule $horizontalRule)
  {
    $this->horizontalRule = $horizontalRule;
  }
  
  public function getHorizontalRule()
  {
    return $this->horizontalRule;
  }
  
  public function setInlineObjectElement(InlineObjectElement $inlineObjectElement)
  {
    $this->inlineObjectElement = $inlineObjectElement;
  }
  
  public function getInlineObjectElement()
  {
    return $this->inlineObjectElement;
  }
  
  public function setPageBreak(PageBreak $pageBreak)
  {
    $this->pageBreak = $pageBreak;
  }
  
  public function getPageBreak()
  {
    return $this->pageBreak;
  }
  
  public function setPerson(Person $person)
  {
    $this->person = $person;
  }
  
  public function getPerson()
  {
    return $this->person;
  }
  
  public function setRichLink(RichLink $richLink)
  {
    $this->richLink = $richLink;
  }
  
  public function getRichLink()
  {
    return $this->richLink;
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


class_alias(ParagraphElement::class, 'Google_Service_Docs_ParagraphElement');
