import { Component } from '@angular/core';
import { FormsModule } from '@angular/forms';
import { IonicModule } from '@ionic/angular';
import { AuthService } from '../../services/auth.service';
import { Router } from '@angular/router';
import { CommonModule } from '@angular/common';

@Component({
  selector: 'app-registro',
  templateUrl: './registro.page.html',
  styleUrls: ['./registro.page.scss'],
  standalone: true,
  imports: [IonicModule, CommonModule, FormsModule]
})
export class RegistroPage {
  userData = {
    username: '',
    password: '',
    nombre: '',
    edad: null,
    fechaNacimiento: '',
    correo: '',
    telefono: ''
  };

  constructor(
    private authService: AuthService,
    private router: Router
  ) {}

  async register() {
    try {
      const success = await this.authService.register(this.userData);
      if (success) {
        await this.router.navigate(['/perfil']);
      }
    } catch (error) {
      console.error('Registration error:', error);
    }
  }
}