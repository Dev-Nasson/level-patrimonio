  <div class="col-lg-6">


      <h3>Marcas</h3>


      <div class="card">
        
          {{-- <div class="card-header">
              <h4 class="card-title mb-0"> Adicionar marca </h4>
          </div> --}}

          <div class="card-body">
              <div class="listjs-table" id="marcaList">

                  <div class="row g-4 mb-3">

                      <div class="col-sm-auto">
                          <div>
                              @can('marca.create')
                              <button type="button" class="btn btn-primary add-btn" data-bs-toggle="modal" id="create-btn"
                                  data-bs-target="#showModal">
                                  <i class="ri-add-line align-bottom me-1"></i>
                                  Adicionar
                              </button>
                              @endcan
                          </div>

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

                      <table class="table align-middle table-nowrap" id="customerTable">

                          <thead class="table-light">
                              <tr>
                                  <th class="sort" data-sort="ordem" style="width: 90px;">Nº Ordem</th>
                                  <th class="sort" data-sort="marca_nome">Nome</th>
                                  <th class="sort" data-sort="status"> Status</th>
                                  <th class="sort" data-sort="action">Acções</th>
                              </tr>
                          </thead>

                          <tbody class="list marca-list form-check-all">

                              <tr class="list-item">
                                  <td class="ordem fw-semibold"></td>

                                  <td class="id d-none"></td>
                                  <td class="categoria_id d-none"></td>
                                  <td class="categoria_nome d-none"></td>

                                  <td class="marca_nome"></td>

                                  <td> <span class="status"></span></td>

                                  <td>
                                      @can('marca.edit')
                                      <button class="btn btn-sm btn-danger edit-item-btn" data-bs-toggle="modal"
                                          data-bs-target="#showModal">
                                          <i class="bx bx-edit-alt"></i>
                                          {{-- Editar --}}
                                      </button>
                                      @endcan

                                      @can('marca.delete')
                                      <button class="btn btn-sm btn-primary remove-item-btn" data-bs-toggle="modal"
                                          data-bs-target="#deleteRecordModal">
                                          <i class="bx bx-trash"></i>
                                          {{-- Remover --}}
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
                          <a class="page-item pagination-prev disabled" href="javascript:void(0);">
                              Previous
                          </a>
                          <ul class="pagination listjs-pagination mb-0"></ul>
                          <a class="page-item pagination-next" href="javascript:void(0);">
                              Next
                          </a>
                      </div>
                  </div>
              </div>
          </div><!-- end card -->
      </div>
      <!-- end col -->
  </div>
