<br><br>
<div class="col-md-4">
    <div class="form-group">
          <label for="serviceHeath">Direcc.A.C.Admin.M.L<small class="text-danger"></small></label>
          <input type="text" name="serviceHeath" id="serviceHeath" value="{{ isset($inspections->serviceHeath) ? $inspections->serviceHeath: old('serviceHeath') }}"
              class="form-control border rounded" placeholder="Nome do Cliente ou Empresa" required>

    </div>
</div>

<div class="col-md-4">
    <div class="form-group">
       <label for="firedepartment">Corpo de Bombeiro <small class="text-danger"></small></label>
        <input type="text" name="firedepartment" id="firedepartment" value="{{ isset($inspections->firedepartment) ? $inspections->firedepartment: old('firedepartment') }}"
            class="form-control border rounded" placeholder="Cadastrar o Nome do corpo de Bombeiro" required>

    </div>
</div>

<div class="col-md-4">
    <div class="form-group">
        <label for="represent">Representante da Empresa <small class="text-danger"></small></label>
        <input type="represent" name="represent" id="represent" value="{{ isset($inspections->classification) ? $inspections->represent: old('represent') }}"
            class="form-control border rounded" placeholder="Representante da Empresa" required>

    </div>
</div>


<div class="col-md-4">
    <div class="form-group">
        <label for="investment">Valor do Investimento<small class="text-danger"></small></label>
        <input type="text" name="investment" id="investment" value="{{ isset($inspections->investment) ? $inspections->investment: old('investment') }}"
            class="form-control border rounded" placeholder="Valor de Investimento da Empresa" required>

    </div>
</div>

<div class="col-md-4">
    <div class="form-group">
        <label for="workforce">Total de Força de Trabalho <small class="text-danger"></small></label>
        <input type="workforce" name="workforce" id="workforce" value="{{ isset($inspections->workforce) ? $inspections->workforce: old('workforce') }}"
            class="form-control border rounded" placeholder="Nº de Força de Trabalho" required>

    </div>
</div>

<div class="col-md-4">
    <div class="form-group">
       <label for="masculine">Masculino<small class="text-danger"></small></label>
        <input type="number" name="masculine" id="masculine" value="{{ isset($inspections->masculine) ? $inspections->masculine: old('masculine') }}"
            class="form-control border rounded" placeholder="Nº Masculino de Força de Trabalho Masculino " required>

    </div>
</div>

<div class="col-md-4">
    <div class="form-group">
        <label for="feminine">Femenino<small class="text-danger"></small></label>
        <input type="number" name="feminine" id="feminine" value="{{ isset($inspections->feminine) ? $inspections->feminine: old('feminine') }}"
            class="form-control border rounded" placeholder="Nº de Força de Trabalho Femenio" required>

    </div>
</div>
<div class="col-md-4">
    <div class="form-group">
        <label for="expatriates">Trabalhadores Expatriados<small class="text-danger"></small></label>
        <input type="number" name="expatriates" id="expatriates" value="{{ isset($inspections->expatriates) ? $inspections->expatriates: old('expatriates') }}"
            class="form-control border rounded" placeholder="Nº de Força de Trabalhadores Expatriados" required>

    </div>
</div>
<div class="col-md-4">
    <div class="form-group">
        <label for="classification">Classificaçao do Empreedimento<small class="text-danger"></small></label>
      <select type="text" name="classification" id="classification" class="form-control border rounded" required>
          @if (isset($inspections->classification))
              <option value="{{ $inspections->classification }}" class="text-primary h6 bg-primary text-white" selected>
                  {{ $inspections->classification }}
              </option>
          @else
              <option disabled selected value="">selecione uma outra opção</option>
          @endif
          <option>Uma Estrela</option>
          <option>Duas Estrelas</option>
          <option>Tres Estrelas</option>
          <option>Quatro Estrelas </option>
          <option>Cinco Estrelas </option>
      </select>

    </div>
</div>

<div class="col-md-12">
    <label for="obs"> <small class="text-danger"></small></label>
    <textarea name="obs" placeholder="Descrição sobre o Cpanel do Infosi"class="form-control rounded"
        style="min-height:50px; min-width:100%">{{ isset($cpanel_infosis->obs) ? $cpanel_infosis->obs : old('obs') }}</textarea>
</div>

<!-- /.col -->
