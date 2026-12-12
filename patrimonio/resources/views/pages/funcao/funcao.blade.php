<div class="col-lg-6">
  <div class="card">
      <div class="card-header">
          <h4 class="card-title mb-0">Adicionar função</h4>
      </div>

      <div class="card-body">
          <div class="listjs-table" id="funcaoList">

              <div class="row g-4 mb-3">
                  <div class="col-sm-auto">
                      @can('funcao.create')
                      <button type="button" class="btn btn-danger add-btn" data-bs-toggle="modal"
                          id="create-btn" data-bs-target="#showModal">
                          <i class="ri-add-line align-bottom me-1"></i>
                          Adicionar
                      </button>
                      @endcan
                  </div>

                  <div class="col-sm">
                      <div class="d-flex justify-content-sm-end">
                          <div class="search-box ms-2">
                              <input type="text" class="form-control search" placeholder="Pesquisar...">
                              <i class="ri-search-line search-icon"></i>
                          </div>
                      </div>
                  </div>
              </div>

              <div class="table-responsive table-card mt-3 mb-1">
                  <table class="table align-middle table-nowrap" id="funcaoTable">
                      <thead class="table-light">

                          <tr>

                              <th scope="col" style="width: 50px;">
                                  <div class="form-check">
                                      <input class="form-check-input" type="checkbox" id="checkAll" value="option">
                                  </div>
                              </th>

                              <th class="sort" data-sort="funcao_nome">Nome</th>
                              <th class="sort" data-sort="descricao">Descrição</th>
                              <th class="sort" data-sort="status">Status</th>
                              <th class="sort" data-sort="action">Acções</th>
                              
                          </tr>

                      </thead>

                      <tbody class="list funcao-list form-check-all">
                          <tr class="list-item">
                              <th scope="row">
                                  <div class="form-check">
                                      <input class="form-check-input" type="checkbox">
                                  </div>
                              </th>

                              <td class="id" style="display:none"></td>

                              <td class="funcao_nome"></td>
                              <td class="descricao"></td>
                              <td><span class="status"></span></td>

                              <td>
                                  @can('funcao.edit')
                                  <button class="btn btn-sm btn-success edit-item-btn" data-bs-toggle="modal"
                                      data-bs-target="#showModal">
                                      <i class="bx bx-edit-alt"></i>
                                  </button>
                                  @endcan

                                  @can('funcao.delete')
                                  <button class="btn btn-sm btn-danger remove-item-btn" data-bs-toggle="modal"
                                      data-bs-target="#deleteRecordModal">
                                      <i class="bx bx-trash"></i>
                                  </button>
                                  @endcan

                              </td>

                          </tr>
                      </tbody>
                  </table>

                  @include('pages.includes.notfound')

              </div>

              <div class="d-flex justify-content-end">

                  <div class="pagination-wrap hstack gap-2">
                      <a class="page-item pagination-prev disabled" href="javascript:void(0);">Previous</a>
                      <ul class="pagination listjs-pagination mb-0"></ul>
                      <a class="page-item pagination-next" href="javascript:void(0);">Next</a>
                  </div>

              </div>


          </div>
      </div>
  </div>
</div>
