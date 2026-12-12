  <div class="col-lg-6">

      <h3>Modelos</h3>



      <div class="card">
          {{-- <div class="card-header">
              <h4 class="card-title mb-0"> Adicionar modelo </h4>
          </div> --}}

          <div class="card-body">
              <div class="listjs-table" id="modeloList">

                  <div class="row g-4 mb-3">

                      <div class="col-sm-auto">
                          <div>
                              @can('modelo.create')
                              <button type="button" class="btn btn-primary add-btn" data-bs-toggle="modal"
                                  id="create-modelo-btn" data-bs-target="#showModalmodelo">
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
                              <!-- BOTÃO -->
                              {{-- <button type="button" class="btn btn-primary ms-2 ">
                                  <i class="ri-equalizer-fill"></i>
                              </button> --}}
                          </div>
                      </div>

                  </div>


                  <div class="table-responsive table-card mt-3 mb-1">

                      <table class="table align-middle table-nowrap" id="modeloTable">

                          <thead class="table-light">
                              <tr>
                                  <th class="sort" data-sort="ordem" style="width: 90px;">Nº Ordem</th>
                                  <th class="sort" data-sort="marca">Marca</th>
                                  <th class="sort" data-sort="modelo">Modelo</th>


                                  <th class="sort" data-sort="status"> Status</th>
                                  <th class="sort" data-sort="action">Acções</th>
                              </tr>
                          </thead>

                          <tbody class="list modelo-list form-check-all">

                              <tr class="list-item">
                                  <td class="ordem fw-semibold"></td>

                                  <td class="id_modelo d-none"></td>
                                  <td class="marca_id d-none"></td>



                                  <td class="marca"></td>

                                  <td class="modelo"></td>


                                  <td>
                                      <span class="status"></span>
                                  </td>

                                  <td>
                                      @can('modelo.edit')
                                      <button class="btn btn-sm btn-danger edit-modelo-btn" data-bs-toggle="modal"
                                          data-bs-target="#showModalmodelo">
                                          <i class="bx bx-edit-alt"></i>
                                          {{-- Editar --}}
                                      </button>

                                      @can('modelo.delete')
                                      <button class="btn btn-sm btn-primary remove-item-btn" data-bs-toggle="modal"
                                          data-bs-target="#deleteRecordModal">
                                          <i class="bx bx-trash"></i>
                                          {{-- Remover --}}
                                      </button>
                                      @endcan
                                      @endcan
                                  </td>
                              </tr>


                          </tbody>

                      </table>




                      @include('pages.includes.notfoundmodelo')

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
