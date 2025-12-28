<?php


namespace Google\Service\Docs;

class StructuralElement extends \Google\Model
{
  
  public $endIndex;
  protected $paragraphType = Paragraph::class;
  protected $paragraphDataType = '';
  protected $sectionBreakType = SectionBreak::class;
  protected $sectionBreakDataType = '';
  
  public $startIndex;
  protected $tableType = Table::class;
  protected $tableDataType = '';
  protected $tableOfContentsType = TableOfContents::class;
  protected $tableOfContentsDataType = '';

  
  public function setEndIndex($endIndex)
  {
    $this->endIndex = $endIndex;
  }
  
  public function getEndIndex()
  {
    return $this->endIndex;
  }
  
  public function setParagraph(Paragraph $paragraph)
  {
    $this->paragraph = $paragraph;
  }
  
  public function getParagraph()
  {
    return $this->paragraph;
  }
  
  public function setSectionBreak(SectionBreak $sectionBreak)
  {
    $this->sectionBreak = $sectionBreak;
  }
  
  public function getSectionBreak()
  {
    return $this->sectionBreak;
  }
  
  public function setStartIndex($startIndex)
  {
    $this->startIndex = $startIndex;
  }
  
  public function getStartIndex()
  {
    return $this->startIndex;
  }
  
  public function setTable(Table $table)
  {
    $this->table = $table;
  }
  
  public function getTable()
  {
    return $this->table;
  }
  
  public function setTableOfContents(TableOfContents $tableOfContents)
  {
    $this->tableOfContents = $tableOfContents;
  }
  
  public function getTableOfContents()
  {
    return $this->tableOfContents;
  }
}


class_alias(StructuralElement::class, 'Google_Service_Docs_StructuralElement');
