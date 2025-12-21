<?php


namespace Google\Service\Dataform;

class CompilationResultAction extends \Google\Model
{
  protected $assertionType = Assertion::class;
  protected $assertionDataType = '';
  protected $canonicalTargetType = Target::class;
  protected $canonicalTargetDataType = '';
  protected $dataPreparationType = DataPreparation::class;
  protected $dataPreparationDataType = '';
  protected $declarationType = Declaration::class;
  protected $declarationDataType = '';
  
  public $filePath;
  
  public $internalMetadata;
  protected $notebookType = Notebook::class;
  protected $notebookDataType = '';
  protected $operationsType = Operations::class;
  protected $operationsDataType = '';
  protected $relationType = Relation::class;
  protected $relationDataType = '';
  protected $targetType = Target::class;
  protected $targetDataType = '';

  
  public function setAssertion(Assertion $assertion)
  {
    $this->assertion = $assertion;
  }
  
  public function getAssertion()
  {
    return $this->assertion;
  }
  
  public function setCanonicalTarget(Target $canonicalTarget)
  {
    $this->canonicalTarget = $canonicalTarget;
  }
  
  public function getCanonicalTarget()
  {
    return $this->canonicalTarget;
  }
  
  public function setDataPreparation(DataPreparation $dataPreparation)
  {
    $this->dataPreparation = $dataPreparation;
  }
  
  public function getDataPreparation()
  {
    return $this->dataPreparation;
  }
  
  public function setDeclaration(Declaration $declaration)
  {
    $this->declaration = $declaration;
  }
  
  public function getDeclaration()
  {
    return $this->declaration;
  }
  
  public function setFilePath($filePath)
  {
    $this->filePath = $filePath;
  }
  
  public function getFilePath()
  {
    return $this->filePath;
  }
  
  public function setInternalMetadata($internalMetadata)
  {
    $this->internalMetadata = $internalMetadata;
  }
  
  public function getInternalMetadata()
  {
    return $this->internalMetadata;
  }
  
  public function setNotebook(Notebook $notebook)
  {
    $this->notebook = $notebook;
  }
  
  public function getNotebook()
  {
    return $this->notebook;
  }
  
  public function setOperations(Operations $operations)
  {
    $this->operations = $operations;
  }
  
  public function getOperations()
  {
    return $this->operations;
  }
  
  public function setRelation(Relation $relation)
  {
    $this->relation = $relation;
  }
  
  public function getRelation()
  {
    return $this->relation;
  }
  
  public function setTarget(Target $target)
  {
    $this->target = $target;
  }
  
  public function getTarget()
  {
    return $this->target;
  }
}


class_alias(CompilationResultAction::class, 'Google_Service_Dataform_CompilationResultAction');
